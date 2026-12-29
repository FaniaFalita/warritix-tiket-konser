<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'WARRITIX - Concert Ticketing')</title>

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Header / Navbar WARRITIX -->
    <header class="navbar">
        <a href="{{ url('/') }}" class="logo">
            WARRITIX<span>.</span>
        </a>

        <nav class="nav-menu">

            <!-- Menu Home -->
            <a href="{{ url('/') }}"
               class="{{ request()->is('/') ? 'active' : '' }}">
                Home
            </a>

            <!-- Menu Concerts -->
            <a href="{{ url('/') }}#concerts">
                Concerts
            </a>

            @auth

                <!-- Menu khusus Admin -->
                @if(Auth::user()->role === 'admin')

                    <!-- Kelola Konser -->
                    <a href="{{ route('admin.concerts.index') }}"
                       class="{{ request()->routeIs('admin.concerts.*') ? 'active' : '' }}">
                        Kelola Konser
                    </a>

                    <!-- Riwayat Pembelian -->
                    <a href="{{ route('admin.orders.index') }}"
                       class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        Riwayat Pembelian
                    </a>

                @endif

                <!-- Menu My Tickets khusus User biasa -->
                @if(Auth::user()->role !== 'admin')
                    <a href="{{ route('orders.index') }}"
                       class="{{ request()->routeIs('orders.index', 'tickets.show') ? 'active' : '' }}">
                        My Tickets
                    </a>
                @endif

            @endauth

            <!-- Menu About -->
            <a href="{{ url('/') }}#about">
                About
            </a>

        </nav>

        <div class="nav-actions">

            <!-- Tombol Login dan Register untuk Guest -->
            @guest
                <button type="button" class="login-btn" data-open-modal="loginModal">
                    Login
                </button>

                <button type="button" class="register-btn" data-open-modal="registerModal">
                    Sign Up
                </button>
            @else

                <!-- Nama User -->
                <span class="user-name" style="color: #c2b4ff; font-weight: 500;">
                    👋 {{ Auth::user()->name }}
                </span>

                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf

                    <button type="submit" class="login-btn"
                            style="border: 1px solid #ff7195 !important;">
                        Logout
                    </button>
                </form>

            @endguest

        </div>
    </header>

    <!-- Konten Utama Dinamis -->
    <main>
        @yield('content')
    </main>

    <!-- Footer WARRITIX -->
    <footer class="footer" id="about">
        <h3>WARRITIX<span>.</span></h3>

        <p>Your gateway to unforgettable live experiences.</p>

        <a href="{{ url('/') }}">Back to Home ↑</a>

        <br>

        <small>&copy; 2026 WARRITIX. All rights reserved.</small>
    </footer>

    <!-- Modal Login & Register -->
    @guest
        @include('profile.partials.auth-modals')
    @endguest

</body>
</html>