<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'WARRITIX - Concert Ticketing'); ?></title>

    <!-- Scripts & Styles via Vite -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>

    <!-- Header / Navbar WARRITIX -->
    <header class="navbar">
        <a href="<?php echo e(url('/')); ?>" class="logo">
            WARRITIX<span>.</span>
        </a>

        <nav class="nav-menu">

            <!-- Menu Home -->
            <a href="<?php echo e(url('/')); ?>"
               class="<?php echo e(request()->is('/') ? 'active' : ''); ?>">
                Home
            </a>

            <!-- Menu Concerts -->
            <a href="<?php echo e(url('/')); ?>#concerts">
                Concerts
            </a>

            <?php if(auth()->guard()->check()): ?>

                <!-- Menu khusus Admin -->
                <?php if(Auth::user()->role === 'admin'): ?>

                    <!-- Kelola Konser -->
                    <a href="<?php echo e(route('admin.concerts.index')); ?>"
                       class="<?php echo e(request()->routeIs('admin.concerts.*') ? 'active' : ''); ?>">
                        Kelola Konser
                    </a>

                    <!-- Riwayat Pembelian -->
                    <a href="<?php echo e(route('admin.orders.index')); ?>"
                       class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                        Riwayat Pembelian
                    </a>

                <?php endif; ?>

                <!-- Menu My Tickets khusus User biasa -->
                <?php if(Auth::user()->role !== 'admin'): ?>
                    <a href="<?php echo e(route('orders.index')); ?>"
                       class="<?php echo e(request()->routeIs('orders.index', 'tickets.show') ? 'active' : ''); ?>">
                        My Tickets
                    </a>
                <?php endif; ?>

            <?php endif; ?>

            <!-- Menu About -->
            <a href="<?php echo e(url('/')); ?>#about">
                About
            </a>

        </nav>

        <div class="nav-actions">

            <!-- Tombol Login dan Register untuk Guest -->
            <?php if(auth()->guard()->guest()): ?>
                <button type="button" class="login-btn" data-open-modal="loginModal">
                    Login
                </button>

                <button type="button" class="register-btn" data-open-modal="registerModal">
                    Sign Up
                </button>
            <?php else: ?>

                <!-- Nama User -->
                <span class="user-name" style="color: #c2b4ff; font-weight: 500;">
                    👋 <?php echo e(Auth::user()->name); ?>

                </span>

                <!-- Tombol Logout -->
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>

                    <button type="submit" class="login-btn"
                            style="border: 1px solid #ff7195 !important;">
                        Logout
                    </button>
                </form>

            <?php endif; ?>

        </div>
    </header>

    <!-- Konten Utama Dinamis -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer WARRITIX -->
    <footer class="footer" id="about">
        <h3>WARRITIX<span>.</span></h3>

        <p>Your gateway to unforgettable live experiences.</p>

        <a href="<?php echo e(url('/')); ?>">Back to Home ↑</a>

        <br>

        <small>&copy; 2026 WARRITIX. All rights reserved.</small>
    </footer>

    <!-- Modal Login & Register -->
    <?php if(auth()->guard()->guest()): ?>
        <?php echo $__env->make('profile.partials.auth-modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

</body>
</html><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/layouts/app.blade.php ENDPATH**/ ?>