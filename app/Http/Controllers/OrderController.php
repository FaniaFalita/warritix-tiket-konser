<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan riwayat pesanan pengguna.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('tickets')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}
