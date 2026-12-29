<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Simpan di: database/migrations/
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();               // dipakai sebagai order_id di Midtrans
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('concert_slug');
            $table->string('concert_name');
            $table->string('ticket_type');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('total');
            $table->json('seat_list');                      // riwayat kursi yang dipesan

            $table->string('status')->default('pending');   // pending, paid, expired, failed
            $table->string('snap_token')->nullable();
            $table->string('payment_type')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};