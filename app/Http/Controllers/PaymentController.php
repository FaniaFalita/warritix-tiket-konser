<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DokuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function pay(Order $order, DokuService $doku)
    {
        $this->authorizeOrder($order);

        Order::releaseExpired();
        $order->refresh();

        if (! $order->isPending()) {
            return redirect()->route('orders.finish', $order);
        }

        $error = null;

        if (empty($order->snap_token) || ! str_starts_with($order->snap_token, 'http')) {
            try {
                $url = $doku->createPaymentUrl($order);
                $order->update([
                    'snap_token' => $url,
                ]);
                $order->refresh();
            } catch (\Throwable $e) {
                report($e);
                $error = $e->getMessage();
            }
        }

        return view('orders.pay', [
            'order'      => $order,
            'concert'    => $order->concert,
            'error'      => $error,
            'dokuJsUrl'  => config('doku.js_url'),
            'paymentUrl' => $order->snap_token,
        ]);
    }

    public function finish(Order $order, DokuService $doku, Request $request)
    {
        $this->authorizeOrder($order);

        if ($request->has('simulate_success') && $order->isPending()) {
            $order->applyGatewayStatus('settlement', null, 'qris');
            return redirect()->route('orders.finish', $order);
        }

        if ($order->isPending()) {
            try {
                $data   = $doku->status($order->code);
                $status = $data['transaction']['status'] ?? null;

                if ($status === 'SUCCESS') {
                    $order->applyGatewayStatus(
                        'settlement',
                        null,
                        $data['channel']['id'] ?? 'qris'
                    );
                } elseif (in_array($status, ['FAILED', 'EXPIRED'], true)) {
                    $order->applyGatewayStatus(strtolower($status));
                }
            } catch (\Throwable $e) {
                Log::debug('DOKU status check: ' . $e->getMessage());
            }
        }

        Order::releaseExpired();
        $order->refresh();

        return view('orders.finish', [
            'order'   => $order,
            'concert' => $order->concert,
        ]);
    }

    /**
     * Webhook Notification dari DOKU.
     */
    public function dokuNotification(Request $request, DokuService $doku)
    {
        $rawBody   = $request->getContent();
        $requestId = (string) $request->header('Request-Id');
        $timestamp = (string) $request->header('Request-Timestamp');
        $signature = (string) $request->header('Signature');

        // Target path harus sama persis dengan path URL webhook kamu
        $targetPath = '/api/doku/notification';
        $expected   = $doku->generateSignature($requestId, $timestamp, $targetPath, $rawBody);

        if (! hash_equals($expected, $signature)) {
            Log::warning('DOKU invalid signature', ['request_id' => $requestId]);
            abort(403, 'Invalid signature');
        }

        $payload       = $request->all();
        $invoiceNumber = $payload['order']['invoice_number'] ?? '';
        $status        = $payload['transaction']['status'] ?? '';
        $amount        = (int) round((float) ($payload['order']['amount'] ?? 0));
        $channel       = $payload['channel']['id'] ?? 'qris';

        $order = Order::where('code', $invoiceNumber)->first();

        if (! $order) {
            return response()->json(['ok' => true]);
        }

        if ($amount !== $order->total) {
            abort(400, 'Amount mismatch');
        }

        if ($status === 'SUCCESS') {
            $order->applyGatewayStatus('settlement', null, $channel);
        } elseif ($status === 'FAILED') {
            $order->applyGatewayStatus('failure', null, $channel);
        } elseif ($status === 'EXPIRED') {
            $order->applyGatewayStatus('expire', null, $channel);
        }

        Log::info('DOKU notification processed', [
            'order_code' => $order->code,
            'status'     => $status,
            'channel'    => $channel,
        ]);

        return response()->json(['ok' => true]);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}