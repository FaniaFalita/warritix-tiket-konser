@extends('layouts.app')

@section('title', 'Checkout - ' . $concert['name'])

@section('content')

<div class="page-wrap">

    <a href="{{ route('concerts.show', $concert['slug']) }}" class="back-link">← Back to concert details</a>

    <div class="checkout-box">

        <div class="detail-card">
            <span class="eyebrow">STEP 3 OF 3</span>
            <h1 class="detail-title">Order Summary</h1>
            <p class="detail-desc">Please review your order before payment.</p>

            <div class="summary-list">
                <div class="summary-row">
                    <span>Concert</span>
                    <strong>{{ $concert['name'] }}</strong>
                </div>
                <div class="summary-row">
                    <span>Date &amp; time</span>
                    <strong>{{ $concert['date'] }}, {{ $concert['time'] }}</strong>
                </div>
                <div class="summary-row">
                    <span>Venue</span>
                    <strong>{{ $concert['location'] }}</strong>
                </div>
                <div class="summary-row">
                    <span>Ticket type</span>
                    <strong>{{ $category['label'] }}</strong>
                </div>
                <div class="summary-row">
                    <span>Seats</span>
                    <strong>{{ implode(', ', $seats) }}</strong>
                </div>
                <div class="summary-row">
                    <span>Price per ticket</span>
                    <strong>Rp{{ number_format($unitPrice, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Quantity</span>
                    <strong>{{ $quantity }}</strong>
                </div>
            </div>

            <div class="panel-total">
                <span>Total</span>
                <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
            </div>

            <p class="panel-note">The payment step will be available soon.</p>

            <a href="{{ route('concerts.show', $concert['slug']) }}" class="modal-submit checkout-back">
                Change Order
            </a>
        </div>

    </div>
</div>

@endsection