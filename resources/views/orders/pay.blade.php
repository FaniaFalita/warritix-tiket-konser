@extends('layouts.app')

@section('title', 'Payment - ' . $order->concert_name)

@section('content')

<div class="page-wrap">

    <a href="{{ route('concerts.show', $order->concert_slug) }}" class="back-link">← Back to concert details</a>

    <div class="checkout-box">

        <div class="detail-card">
            <span class="eyebrow">STEP 3 OF 3</span>
            <h1 class="detail-title">Payment</h1>
            <p class="detail-desc">Review your order, then continue to payment.</p>

            <div class="countdown-box">
                Complete your payment within
                <strong id="countdown"
                        data-remaining="{{ max(0, $order->expires_at->timestamp - now()->timestamp) }}">--:--</strong>
            </div>

            <div class="summary-list">
                <div class="summary-row">
                    <span>Order code</span>
                    <strong>{{ $order->code }}</strong>
                </div>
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
                    <span>Price per ticket</span>
                    <strong>Rp{{ number_format($order->unit_price, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Quantity</span>
                    <strong>{{ $order->quantity }}</strong>
                </div>
            </div>

            <div class="panel-total">
                <span>Total</span>
                <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
            </div>

            @if ($error)
                <p class="form-error" style="margin-top: 18px;">{{ $error }}</p>
            @endif

            @if (! $error && $paymentUrl)
                <a href="{{ $paymentUrl }}"
                   class="modal-submit"
                   id="payButton"
                   style="display: block; text-align: center; text-decoration: none;">
                    Pay Now
                </a>
            @else
                <button type="button" class="modal-submit" id="payButton" disabled>
                    Pay Now
                </button>
            @endif

            @unless (config('doku.is_production'))
                <p class="panel-note pay-note">Test mode: no real money is charged.</p>
            @endunless
        </div>

    </div>
</div>

@unless ($error)
    <script src="{{ $dokuJsUrl }}"></script>
@endunless

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===== Hitung mundur =====
    const countdown = document.getElementById('countdown');
    const payButton = document.getElementById('payButton');

    let remaining = Number(countdown.dataset.remaining);

    function tick() {
        if (remaining <= 0) {
            countdown.textContent = '00:00';
            payButton.disabled = true;
            setTimeout(() => window.location.reload(), 1500);
            return;
        }

        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        countdown.textContent = m + ':' + s;
        remaining--;
        setTimeout(tick, 1000);
    }

    tick();

    // ===== Redirect langsung ke halaman pembayaran resmi DOKU =====
    @unless ($error)
    const paymentUrl = @json($paymentUrl);

    payButton.addEventListener('click', function () {
        if (paymentUrl) {
            payButton.disabled = true;
            payButton.textContent = 'Redirecting to DOKU...';
            window.location.href = paymentUrl;
        }
    });
    @endunless
});
</script>

@endsection