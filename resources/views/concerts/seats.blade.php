@extends('layouts.app')

@section('title', 'Choose Seats - ' . $concert['name'])

@section('content')

<div class="page-wrap">

    <a href="{{ route('concerts.show', $concert['slug']) }}" class="back-link">← Back to concert details</a>

    <div class="detail-layout">

        {{-- ===== DENAH KURSI ===== --}}
        <div class="detail-main">

            <div class="detail-card">
                <span class="eyebrow">STEP 2 OF 3</span>
                <h1 class="detail-title">Choose Your Seats</h1>
                <p class="detail-desc">
                    {{ $concert['name'] }} &middot; {{ $category['label'] }} section &middot;
                    select <strong>{{ $quantity }}</strong> seat{{ $quantity > 1 ? 's' : '' }}.
                </p>

                @if ($errors->any())
                    <p class="form-error">{{ $errors->first() }}</p>
                @endif

                <div class="seat-map">

                    <div class="stage-bar">STAGE</div>

                    @foreach ($rows as $rowLabel => $seats)
                        <div class="seat-row">
                            <span class="row-label">{{ $rowLabel }}</span>

                            @foreach ($seats as $seat)
                                <button type="button"
                                        class="seat {{ $seat['taken'] ? 'taken' : '' }} {{ $seat['number'] === intdiv($perRow, 2) ? 'aisle-after' : '' }}"
                                        data-seat="{{ $seat['id'] }}"
                                        aria-label="Seat {{ $seat['id'] }}{{ $seat['taken'] ? ' (taken)' : '' }}"
                                        {{ $seat['taken'] ? 'disabled' : '' }}>
                                    {{ $seat['number'] }}
                                </button>
                            @endforeach

                            <span class="row-label">{{ $rowLabel }}</span>
                        </div>
                    @endforeach

                </div>

                <div class="seat-legend">
                    <span><i class="seat-dot"></i> Available</span>
                    <span><i class="seat-dot selected"></i> Selected</span>
                    <span><i class="seat-dot taken"></i> Taken</span>
                </div>
            </div>

        </div>


        {{-- ===== RINGKASAN ===== --}}
        <aside class="ticket-panel">

            <h2>Your Selection</h2>
            <p class="panel-note">{{ $concert['name'] }}<br>{{ $concert['date'] }} &middot; {{ $concert['time'] }}</p>

            <div class="summary-list">
                <div class="summary-row">
                    <span>Ticket type</span>
                    <strong>{{ $category['label'] }}</strong>
                </div>
                <div class="summary-row">
                    <span>Price per ticket</span>
                    <strong>Rp{{ number_format($category['price'], 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Seats needed</span>
                    <strong>{{ $quantity }}</strong>
                </div>
                <div class="summary-row">
                    <span>Selected seats</span>
                    <strong id="selectedList">-</strong>
                </div>
            </div>

            <div class="panel-total">
                <span>Total</span>
                <strong id="seatTotal">Rp0</strong>
            </div>

            <p class="panel-note" id="seatHint" aria-live="polite"></p>

            <form method="POST"
                  action="{{ route('concerts.checkout', $concert['slug']) }}"
                  id="seatForm">
                @csrf
                <input type="hidden" name="category" value="{{ $categoryKey }}">
                <input type="hidden" name="quantity" value="{{ $quantity }}">
                <div id="seatInputs"></div>

                <button type="submit" class="modal-submit" id="continueBtn" disabled>
                    Continue to Checkout
                </button>
            </form>

        </aside>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const maxSeats  = @json($quantity);
    const unitPrice = @json($category['price']);

    const seatButtons = [...document.querySelectorAll('.seat:not(.taken)')];
    const selected    = [];

    const listEl     = document.getElementById('selectedList');
    const totalEl    = document.getElementById('seatTotal');
    const hintEl     = document.getElementById('seatHint');
    const inputsEl   = document.getElementById('seatInputs');
    const continueEl = document.getElementById('continueBtn');

    const rupiah = amount =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(amount);

    function render() {
        const sorted = [...selected].sort((a, b) =>
            a.localeCompare(b, undefined, { numeric: true })
        );

        listEl.textContent = sorted.length ? sorted.join(', ') : '-';
        totalEl.textContent = rupiah(unitPrice * selected.length);

        inputsEl.innerHTML = '';
        sorted.forEach(seat => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'seats[]';
            input.value = seat;
            inputsEl.appendChild(input);
        });

        const remaining = maxSeats - selected.length;

        continueEl.disabled = remaining !== 0;

        hintEl.textContent = remaining > 0
            ? 'Select ' + remaining + ' more seat' + (remaining > 1 ? 's' : '') + '.'
            : 'All seats selected. You can continue.';
    }

    seatButtons.forEach(button => {
        button.addEventListener('click', function () {
            const seat = this.dataset.seat;
            const index = selected.indexOf(seat);

            if (index > -1) {
                selected.splice(index, 1);
                this.classList.remove('selected');
            } else {
                if (selected.length >= maxSeats) {
                    hintEl.textContent =
                        'You can only select ' + maxSeats + ' seat' + (maxSeats > 1 ? 's' : '') +
                        '. Unselect one first.';
                    return;
                }

                selected.push(seat);
                this.classList.add('selected');
            }

            render();
        });
    });

    render();
});
</script>

@endsection