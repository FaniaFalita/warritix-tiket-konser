@extends('layouts.app')

@section('title', 'Riwayat Pembelian - WARRITIX')

@section('content')

<style>
    .admin-order-page {
        background: #10111b;
        min-height: 75vh;
        padding: 45px 4% 70px;
        color: #fff;
    }

    .admin-header {
        margin-bottom: 30px;
    }

    .admin-eyebrow {
        color: #9275ff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .admin-header h1 {
        font-size: 30px;
        font-weight: 800;
        margin: 10px 0;
        color: #fff;
    }

    .admin-header p {
        color: #a5a6b5;
        font-size: 13px;
    }

    .admin-table-card {
        background: #191b2a;
        border: 1px solid #2b2d3e;
        border-radius: 13px;
        overflow: hidden;
        width: 100%;
    }

    .admin-table-heading {
        padding: 20px 22px;
        border-bottom: 1px solid #2b2d3e;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .admin-table-heading h2 {
        color: #fff;
        font-size: 16px;
        font-weight: 700;
    }

    .admin-table-heading span {
        color: #a5a6b5;
        font-size: 12px;
    }

    .admin-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        min-width: 0;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .admin-table th {
        background: #202232;
        color: #a5a6b5;
        font-size: 10px;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        text-align: left;
        padding: 14px 8px;
        font-weight: 700;
        overflow-wrap: break-word;
    }

    .admin-table td {
        padding: 15px 8px;
        border-top: 1px solid #2b2d3e;
        color: #d8d8e4;
        font-size: 11px;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .admin-table tr:hover td {
        background: #202232;
    }

    .order-code {
        color: #c0b3ff;
        font-size: 10px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .buyer-name {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .buyer-email {
        color: #a5a6b5;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .order-concert {
        color: #fff;
        font-size: 11px;
        font-weight: 700;
    }

    .order-ticket {
        color: #b8b8c8;
        font-size: 11px;
    }

    .order-total {
        color: #c0b3ff;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-status {
        display: inline-block;
        padding: 5px 7px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-paid {
        color: #6fe09a;
        background: #2ecc7120;
        border: 1px solid #2ecc7155;
    }

    .status-pending {
        color: #ffd36a;
        background: #f1c40f20;
        border: 1px solid #f1c40f55;
    }

    .status-failed {
        color: #ff7195;
        background: #ff719520;
        border: 1px solid #ff719555;
    }

    .status-expired {
        color: #aaaabb;
        background: #77778820;
        border: 1px solid #77778855;
    }

    .status-default {
        color: #c0b3ff;
        background: #9275ff20;
        border: 1px solid #9275ff55;
    }

    .admin-empty {
        text-align: center;
        padding: 40px 15px !important;
        color: #a5a6b5 !important;
    }

    .admin-pagination {
        margin-top: 25px;
    }

    .admin-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        color: #a5a6b5;
    }

    .admin-pagination nav span,
    .admin-pagination nav a {
        color: #c0b3ff;
    }

    .admin-pagination nav a:hover {
        color: #fff;
    }

    /* Pengaturan lebar setiap kolom */
    .admin-table th:nth-child(1),
    .admin-table td:nth-child(1) {
        width: 12%;
    }

    .admin-table th:nth-child(2),
    .admin-table td:nth-child(2) {
        width: 16%;
    }

    .admin-table th:nth-child(3),
    .admin-table td:nth-child(3) {
        width: 15%;
    }

    .admin-table th:nth-child(4),
    .admin-table td:nth-child(4) {
        width: 9%;
    }

    .admin-table th:nth-child(5),
    .admin-table td:nth-child(5) {
        width: 7%;
    }

    .admin-table th:nth-child(6),
    .admin-table td:nth-child(6) {
        width: 13%;
    }

    .admin-table th:nth-child(7),
    .admin-table td:nth-child(7) {
        width: 16%;
    }

    .admin-table th:nth-child(8),
    .admin-table td:nth-child(8) {
        width: 12%;
    }

    @media (max-width: 900px) {
        .admin-order-page {
            padding: 35px 3% 55px;
        }

        .admin-table {
            min-width: 850px;
        }
    }

    @media (max-width: 600px) {
        .admin-header h1 {
            font-size: 25px;
        }

        .admin-table-heading {
            padding: 16px;
        }
    }
</style>

<div class="admin-order-page">

    <div class="admin-header">
        <div>
            <span class="admin-eyebrow">WARRITIX ADMIN PANEL</span>

            <h1>Riwayat Pembelian</h1>

            <p>
                Monitor seluruh transaksi pembelian tiket dari semua pengguna WARRITIX.
            </p>
        </div>
    </div>

    <div class="admin-table-card">

        <div class="admin-table-heading">
            <h2>Daftar Transaksi</h2>

            <span>
                {{ $orders->total() }} transaksi tercatat
            </span>
        </div>

        <div class="admin-table-scroll">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Pembeli</th>
                        <th>Konser</th>
                        <th>Jenis Tiket</th>
                        <th>Jumlah</th>
                        <th>Total Pembayaran</th>
                        <th>Tanggal Pembelian</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($orders as $order)

                        @php
                            $status = strtolower($order->status ?? '');
                        @endphp

                        <tr>

                            <!-- Kode Transaksi -->
                            <td>
                                <span class="order-code">
                                    {{ $order->code }}
                                </span>
                            </td>

                            <!-- Informasi Pembeli -->
                            <td>
                                <div class="buyer-name">
                                    {{ $order->user?->name ?? 'User tidak ditemukan' }}
                                </div>

                                <div class="buyer-email">
                                    {{ $order->user?->email ?? '-' }}
                                </div>
                            </td>

                            <!-- Nama Konser -->
                            <td>
                                <div class="order-concert">
                                    {{ $order->concert_name }}
                                </div>
                            </td>

                            <!-- Jenis Tiket -->
                            <td>
                                <span class="order-ticket">
                                    {{ $order->ticket_type }}
                                </span>
                            </td>

                            <!-- Jumlah Tiket -->
                            <td>
                                {{ $order->quantity }} tiket
                            </td>

                            <!-- Total Pembayaran -->
                            <td>
                                <span class="order-total">
                                    Rp{{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- Tanggal Pembelian -->
                            <td>
                                {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                            </td>

                            <!-- Status Pembayaran -->
                            <td>

                                @if ($status === 'paid')

                                    <span class="order-status status-paid">
                                        ● Paid
                                    </span>

                                @elseif ($status === 'pending')

                                    <span class="order-status status-pending">
                                        ● Pending
                                    </span>

                                @elseif ($status === 'failed')

                                    <span class="order-status status-failed">
                                        ● Failed
                                    </span>

                                @elseif ($status === 'expired')

                                    <span class="order-status status-expired">
                                        ● Expired
                                    </span>

                                @else

                                    <span class="order-status status-default">
                                        ● {{ ucfirst($status ?: 'Unknown') }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="admin-empty">
                                Belum ada riwayat pembelian.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="admin-pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection