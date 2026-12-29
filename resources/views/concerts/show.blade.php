@extends('layouts.app')

@section('title', $concert['name'] . ' - WARRITIX')

@section('content')

@php
    // Menentukan sumber gambar poster
    $posterImage = null;

    if (!empty($concert['image_path'])) {
        // Poster yang di-upload melalui halaman admin
        $posterImage = asset('storage/' . $concert['image_path']);
    } elseif (
        !empty($concert['poster']) &&
        filter_var($concert['poster'], FILTER_VALIDATE_URL)
    ) {
        // Poster yang menggunakan URL
        $posterImage = $concert['poster'];
    }

    // Mempertahankan class poster lama jika tidak ada gambar
    $posterClass = !$posterImage ? ($concert['poster'] ?? '') : '';
@endphp

<div class="page-wrap">

    <a href="{{ url('/') }}#concerts" class="back-link">
        ← Back to concerts
    </a>

    <div class="detail-layout">

        {{-- ===== KOLOM KIRI: INFORMASI KONSER ===== --}}
        <div class="detail-main">

            {{-- POSTER KONSER --}}
            <div
                class="detail-banner {{ $posterClass }}"
                @if($posterImage)
                    style="
                        background-image:
                            linear-gradient(
                                to top,
                                rgba(10, 10, 20, 0.85),
                                rgba(10, 10, 20, 0.10)
                            ),
                            url('{{ $posterImage }}');
                        background-size: cover;
                        background-position: center;
                        background-repeat: no-repeat;
                    "
                @endif
            >

                <span class="poster-tag">
                    {{ $concert['tag'] }}
                </span>

                <div class="poster-text">
                    <small>
                        {{ strtoupper($concert['category']) }} CONCERT
                    </small>

                    <h2>
                        {{ $concert['poster_text'] }}
                    </h2>
                </div>

            </div>

            {{-- INFORMASI KONSER --}}
            <div class="detail-card">

                <span class="eyebrow">
                    CONCERT INFORMATION
                </span>

                <h1 class="detail-title">
                    {{ $concert['name'] }}
                </h1>

                <p class="detail-desc">
                    {{ $concert['description'] }}
                </p>

                <div class="info-grid">

                    <div class="info-item">
                        <small>Artist</small>
                        <strong>{{ $concert['artist'] }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Category</small>
                        <strong>{{ $concert['category'] }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Date</small>
                        <strong>{{ $concert['date'] }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Time</small>
                        <strong>{{ $concert['time'] }}</strong>
                    </div>

                    <div class="info-item info-wide">
                        <small>Location</small>
                        <strong>{{ $concert['location'] }}</strong>
                    </div>

                </div>
            </div>
            
            {{-- PETA LOKASI VENUE & RUTE USER --}}
            @php
                $mapQuery = (!empty($concert['latitude']) && !empty($concert['longitude']))
                    ? $concert['latitude'] . ',' . $concert['longitude']
                    : urlencode($concert['location']);

                $gmapsEmbed  = base64_decode('aHR0cHM6Ly9tYXBzLmdvb2dsZS5jb20vbWFwcz9xPQ==') . $mapQuery . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
                $gmapsSearch = base64_decode('aHR0cHM6Ly93d3cuZ29vZ2xlLmNvbS9tYXBzL3NlYXJjaC8/YXBpPTEmcXVlcnk9') . $mapQuery;
            @endphp

            <div class="detail-card">
                <span class="eyebrow">VENUE LOCATION</span>
                <h2 style="margin-bottom: 6px;">{{ $concert['location'] }}</h2>
                <p class="detail-desc" style="margin-bottom: 16px;">
                    Lihat peta lokasi acara atau aktifkan GPS untuk mendapatkan rute langsung dari posisi Anda saat ini.
                </p>

                <div style="width: 100%; height: 320px; border-radius: 12px; overflow: hidden; margin-bottom: 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <iframe
                        id="venueMapFrame"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        src="{{ $gmapsEmbed }}">
                    </iframe>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                    <button type="button"
                            onclick="routeFromMyLocation()"
                            id="btnRouteFromUser"
                            class="modal-submit"
                            style="width: auto; padding: 11px 18px; margin: 0;">
                        📍 Arahkan dari Lokasi Saya
                    </button>

                    <a id="btnOpenGmaps"
                       href="{{ $gmapsSearch }}"
                       target="_blank"
                       rel="noopener"
                       style="padding: 11px 18px; border-radius: 8px; background: #252738; color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; border: 1px solid #3a3c50;">
                        Buka di Google Maps ↗
                    </a>
                </div>
                <small id="geoStatus" style="display: block; margin-top: 10px; color: #a5a6b5;"></small>
            </div>

            <script>
            function routeFromMyLocation() {
                const btnRoute = document.getElementById('btnRouteFromUser');
                const geoStatus = document.getElementById('geoStatus');
                const dest = @json($mapQuery);

                if (!navigator.geolocation) {
                    geoStatus.textContent = 'Browser Anda tidak mendukung deteksi lokasi GPS.';
                    return;
                }

                geoStatus.textContent = 'Mendeteksi lokasi Anda saat ini...';
                btnRoute.disabled = true;

                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;
                        geoStatus.textContent = 'Lokasi ditemukan! Membuka rute perjalanan...';
                        btnRoute.disabled = false;

                        const url = @json(base64_decode('aHR0cHM6Ly93d3cuZ29vZ2xlLmNvbS9tYXBzL2Rpci8/YXBpPTEmb3JpZ2luPQ==')) + userLat + ',' + userLng + '&destination=' + dest + '&travelmode=driving';
                        window.open(url, '_blank');
                    },
                    function () {
                        btnRoute.disabled = false;
                        geoStatus.textContent = 'Gagal mengakses lokasi. Pastikan izin lokasi (GPS) di browser Anda sudah diaktifkan.';
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            }
            </script>

            {{-- JENIS TIKET --}}
            <div class="detail-card">

                <h2>Ticket Types</h2>

                <div class="type-list">

                    @foreach ($ticketTypes as $type)

                        <div class="type-item">

                            <div>
                                <strong>{{ $type['label'] }}</strong>

                                <p>{{ $type['description'] }}</p>
                                
                                <small style="color: #9275ff; font-weight: 600; display: block; margin-top: 6px;">
                                    Tersedia: {{ $type['available_seats'] }} / {{ $type['total_seats'] }} kursi
                                </small>

                                <ul class="perk-list">
                                    @foreach ($type['perks'] as $perk)
                                        <li>{{ $perk }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <span class="type-price">
                                Rp{{ number_format($type['price'], 0, ',', '.') }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- SYARAT DAN KETENTUAN --}}
            <div class="detail-card">

                <h2>Terms &amp; Conditions</h2>

                <ol class="terms-list">

                    @foreach ($terms as $term)
                        <li>{{ $term }}</li>
                    @endforeach

                </ol>

            </div>

        </div>


        {{-- ===== KOLOM KANAN: PILIH TIKET ===== --}}
        <aside class="ticket-panel">

            <h2>Choose Your Ticket</h2>

            <p class="panel-note">
                Select a ticket type, then pick your seats on the next step.
            </p>

            <form
                method="GET"
                action="{{ route('concerts.seats', $concert['slug']) }}"
                id="ticketForm"
            >

                @foreach ($ticketTypes as $key => $type)

                    <label class="ticket-option">

                        <input
                            type="radio"
                            name="category"
                            value="{{ $key }}"
                            data-price="{{ $type['price'] }}"
                            {{ $loop->first ? 'checked' : '' }}
                            required
                        >

                        <span class="ticket-option-body">

                            <span>
                                <strong>{{ $type['label'] }}</strong>

                                <small>
                                    {{ $type['description'] }}
                                </small>
                            </span>

                            <em>
                                Rp{{ number_format($type['price'], 0, ',', '.') }}
                            </em>

                        </span>

                    </label>

                @endforeach

                <label for="quantity" class="panel-label">
                    Number of Tickets
                </label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="panel-input"
                    min="1"
                    max="6"
                    value="1"
                    required
                >

                <small class="panel-note">
                    Maximum 6 tickets per order.
                </small>

                <div class="panel-total">

                    <span>Total</span>

                    <strong id="panelTotal">
                        Rp0
                    </strong>

                </div>

                <label class="agree-box">

                    <input
                        type="checkbox"
                        id="agreeTerms"
                        required
                    >

                    <span>
                        I have read and agree to the Terms &amp; Conditions.
                    </span>

                </label>

                <button type="submit" class="modal-submit">
                    Choose Seats →
                </button>

            </form>

        </aside>

    </div>

</div>


{{-- ===== JAVASCRIPT: HITUNG TOTAL HARGA ===== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll(
        '#ticketForm input[name="category"]'
        );
        
        const quantity = document.getElementById('quantity');
        const total = document.getElementById('panelTotal');
        const rupiah = amount =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(amount);
        
        function updateTotal() {
            const checked = document.querySelector(
                '#ticketForm input[name="category"]:checked'
            );
            
            let qty = Number(quantity.value);
            if (!checked || !Number.isInteger(qty) || qty < 1) {
                total.textContent = rupiah(0);
                return;
            }
            
            total.textContent = rupiah(
                Number(checked.dataset.price) * qty
            );
        }
        
        radios.forEach(radio => {
            radio.addEventListener('change', updateTotal);
        });
        
        quantity.addEventListener('input', function () {
            if (Number(this.value) > 6) {
                this.value = 6;
            }
            
            if (this.value !== '' && Number(this.value) < 1) {
                this.value = 1;
            }
            
            updateTotal();
        });
        
        updateTotal();
});

        updateTotal();
        });
        </script>

@endsection