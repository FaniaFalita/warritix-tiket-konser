<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

/*
| Simpan di: app/Services/MidtransService.php  (buat foldernya jika belum ada)
*/

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = (string) config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * Minta Snap token. Harga diambil dari order di database (hasil hitung server).
     */
    public function snapToken(Order $order): string
    {
        if (! config('midtrans.server_key')) {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env.');
        }

        // Sisa waktu order, supaya kedaluwarsa Midtrans mengikuti order kita
        $remaining = $order->expires_at->timestamp - now()->timestamp;
        $minutes   = max(1, intdiv($remaining, 60));

        $params = [
            'transaction_details' => [
                'order_id'     => $order->code,
                'gross_amount' => $order->total,
            ],
            'item_details' => [[
                'id'       => $order->concert_slug . '-' . Str::slug($order->ticket_type),
                'price'    => $order->unit_price,
                'quantity' => $order->quantity,
                'name'     => Str::limit($order->concert_name . ' - ' . $order->ticket_type, 50, ''),
            ]],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
            ],
            'expiry' => [
                'unit'     => 'minutes',
                'duration' => $minutes,
            ],
            'callbacks' => [
                'finish' => route('orders.finish', $order),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Cek status transaksi langsung ke Midtrans (array).
     */
    public function status(string $orderCode): array
    {
        $result = Transaction::status($orderCode);

        return json_decode(json_encode($result), true) ?? [];
    }
}