<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::post('/doku/notification', [PaymentController::class, 'dokuNotification']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/midtrans/notification', [PaymentController::class, 'notification']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
