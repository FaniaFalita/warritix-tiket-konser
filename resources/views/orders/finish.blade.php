@extends('layouts.app')

@section('title', 'Payment Result - ' . $order->concert_name)

@section('content')

<div class="page-wrap">

    <div class="checkout-box">

        <div class="detail-card result-box">

            {{-- ========== BERHASIL ========== --}}
            @if ($order->isPaid())

                <div class="status-icon success">✓</div>
                <h1 class="detail-title">Payment Successful!</h1>
                <p class="detail-desc">
                    Thank you! Your payment has been received and your tickets are confirmed.
                </p>

                <span class="booking-code">{{ $order->code }}</span>

            {{-- ========== MENUNGGU ========== --}}
            @elseif ($order->isPending())

                <div class="status-icon waiting">...</div>
                <h1 class="detail-title">Waiting for Payment</h1>
                <p class="detail-desc">
                    We haven't received your payment yet. If you already paid, please wait a moment—this page will update automatically.
                </p>

                <span class="booking-code">{{ $order->code }}</span>

            {{-- ========== GAGAL / KEDALUWARSA ========== --}}
            @else

                <div class="status-icon failed">✕</div>
                <h1 class="detail-title">
                    {{ $order->status === 'expired' ? 'Payment Expired' : 'Payment Failed' }}
                </h1>
                <p class="detail-desc">
                    {{ $order->status === 'expired'
                        ? 'The payment time limit has passed and your seats were released.'
                        : 'Your payment could not be completed and your seats were released.' }}
                    Please choose your seats again.
                </p>

            @endif


            <div class="summary-list">
                <div class="summary-row">
                    <span>Concert</span>
                    <strong>{{ $order->concert_name }}</strong>
                </div>
                @if ($concert)
                    <div class="summary-row">
                        <span>Date &amp; time</span>
                        <strong>{{ $concert['date'] }}, {{ $concert['time'] }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Venue</span>
                        <strong>{{ $concert['location'] }}</strong>
                    </div>
                @endif
                <div class="summary-row">
                    <span>Ticket type</span>
                    <strong>{{ $order->ticket_type }}</strong>
                </div>
                <div class="summary-row">
                    <span>Seats</span>
                    <strong>{{ implode(', ', $order->seat_list) }}</strong>
                </div>
                <div class="summary-row">
                    <span>Quantity</span>
                    <strong>{{ $order->quantity }}</strong>
                </div>
                @if ($order->isPaid())
                    <div class="summary-row">
                        <span>Payment method</span>
                        <strong>{{ $order->payment_type ? strtoupper(str_replace('_', ' ', $order->payment_type)) : '-' }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Paid at</span>
                        <strong>{{ $order->paid_at?->timezone(config('app.timezone'))->format('d M Y, H:i') }}</strong>
                    </div>
                @endif
            </div>

            <div class="panel-total">
                <span>{{ $order->isPaid() ? 'Total paid' : 'Total' }}</span>
                <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
            </div>


            <div class="result-actions">
                @if ($order->isPaid())

                    <a href="{{ url('/') }}" class="modal-submit">Back to Home</a>

                @elseif ($order->isPending())

                    <a href="{{ route('orders.finish', $order) }}" class="modal-submit btn-outline">Check Status</a>
                    <a href="{{ route('orders.pay', $order) }}" class="modal-submit">Continue Payment</a>

                @else

                    <a href="{{ url('/') }}" class="modal-submit btn-outline">Back to Home</a>
                    <a href="{{ route('concerts.show', $order->concert_slug) }}" class="modal-submit">Choose Seats Again</a>

                @endif
            </div>

        </div>

    </div>
</div>

@if ($order->isPending())
<script>
    // Otomatis refresh setiap 4 detik selama status masih pending
    setTimeout(function () {
        window.location.reload();
    }, 4000);
</script>
@endif

@endsection