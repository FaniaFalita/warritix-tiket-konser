<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DokuService
{
    private string $clientId;
    private string $secretKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->clientId  = (string) config('doku.client_id');
        $this->secretKey = (string) config('doku.secret_key');
        $this->baseUrl   = (string) config('doku.base_url');
    }

    /**
     * Generate Payment URL DOKU Checkout.
     */
    public function createPaymentUrl(Order $order): string
    {
        if (! $this->clientId || ! $this->secretKey) {
            throw new \RuntimeException('DOKU_CLIENT_ID atau DOKU_SECRET_KEY belum diisi di .env.');
        }

        $targetPath = '/checkout/v1/payment';
        $requestId  = (string) Str::uuid();
        $timestamp  = gmdate('Y-m-d\TH:i:s\Z');

        $remaining  = $order->expires_at->timestamp - now()->timestamp;
        $minutes    = max(1, intdiv($remaining, 60));

        $body = [
            'order' => [
                'amount'           => $order->total,
                'invoice_number'   => $order->code,
                'currency'         => 'IDR',
                'callback_url'     => route('orders.finish', $order),
                'auto_redirect'    => true,
                'line_items'       => [[
                    'name'     => Str::limit($order->concert_name . ' - ' . $order->ticket_type, 50, ''),
                    'price'    => $order->unit_price,
                    'quantity' => $order->quantity,
                ]],
            ],
            'payment' => [
                'payment_due_date' => $minutes,
            ],
            'customer' => [
                'id'    => (string) $order->user_id,
                'name'  => $order->user->name,
                'email' => $order->user->email,
            ],
        ];

        $jsonBody  = json_encode($body, JSON_UNESCAPED_SLASHES);
        $signature = $this->generateSignature($requestId, $timestamp, $targetPath, $jsonBody);

        $response = Http::withHeaders([
            'Client-Id'         => $this->clientId,
            'Request-Id'        => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature'         => $signature,
            'Content-Type'      => 'application/json',
        ])->withBody($jsonBody, 'application/json')
          ->post($this->baseUrl . $targetPath);

        if (! $response->successful()) {
            throw new \RuntimeException('DOKU Error: ' . $response->body());
        }

        $paymentUrl = $response->json('response.payment.url');

        if (! $paymentUrl) {
            throw new \RuntimeException('Payment URL tidak ditemukan dari respons DOKU.');
        }

        return $paymentUrl;
    }

    /**
     * Cek status transaksi langsung ke DOKU Status API.
     */
    public function status(string $invoiceNumber): array
    {
        $targetPath = '/orders/v1/status/' . $invoiceNumber;
        $requestId  = (string) Str::uuid();
        $timestamp  = gmdate('Y-m-d\TH:i:s\Z');

        $signature = $this->generateSignature($requestId, $timestamp, $targetPath, null);

        $response = Http::withHeaders([
            'Client-Id'         => $this->clientId,
            'Request-Id'        => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature'         => $signature,
        ])->get($this->baseUrl . $targetPath);

        return $response->json() ?? [];
    }

    /**
     * Generate HMAC-SHA256 Signature sesuai standar DOKU Non-SNAP.
     */
    public function generateSignature(string $requestId, string $timestamp, string $targetPath, ?string $rawBody): string
    {
        $component = "Client-Id:{$this->clientId}\n"
                   . "Request-Id:{$requestId}\n"
                   . "Request-Timestamp:{$timestamp}\n"
                   . "Request-Target:{$targetPath}";

        if ($rawBody !== null) {
            $digest     = base64_encode(hash('sha256', $rawBody, true));
            $component .= "\nDigest:{$digest}";
        }

        $hmac = hash_hmac('sha256', $component, $this->secretKey, true);

        return 'HMACSHA256=' . base64_encode($hmac);
    }
}