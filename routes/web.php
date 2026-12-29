<?php

use App\Http\Controllers\ConcertController;
use App\Http\Controllers\Admin\ConcertController as AdminConcertController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TicketController;
use App\Models\Concert;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    $concerts = Concert::where('is_active', true)
        ->latest()
        ->get();

    $categories = [
        'Pop',
        'RnB',
        'Festival',
        'K-POP',
        'Rock & Metal',
        'Hip Hop / Rap',
        'Dangdut',
    ];

    return view('home', compact('concerts', 'categories'));
})->name('home');

// Public Concert
Route::get('/concerts/{slug}', [ConcertController::class, 'show'])
    ->name('concerts.show');

Route::get('/concerts/{slug}/seats', [ConcertController::class, 'seats'])
    ->name('concerts.seats');

// Authenticated User
Route::middleware('auth')->group(function () {

    Route::post('/concerts/{slug}/checkout', [ConcertController::class, 'checkout'])
        ->name('concerts.checkout');

    Route::get('/orders/{order}/pay', [PaymentController::class, 'pay'])
        ->name('orders.pay');

    Route::get('/orders/{order}/finish', [PaymentController::class, 'finish'])
        ->name('orders.finish');

    Route::get('/my-tickets', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/my-tickets/{ticket}', [TicketController::class, 'show'])
        ->name('tickets.show');
});

// Admin Management
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Riwayat Pembelian Semua User
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        // Mengaktifkan kembali konser
        Route::patch(
            '/concerts/{concert}/activate',
            [AdminConcertController::class, 'activate']
        )->name('concerts.activate');

        // CRUD konser
        Route::resource('concerts', AdminConcertController::class);
    });

// Midtrans Notification
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('midtrans.notification');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';