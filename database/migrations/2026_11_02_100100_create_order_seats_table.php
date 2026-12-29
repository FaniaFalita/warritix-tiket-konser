<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Simpan di: database/migrations/
| Tabel "kunci kursi": satu kursi per konser hanya boleh dimiliki satu order aktif.
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('concert_slug');
            $table->string('seat', 5);
            $table->timestamps();

            $table->unique(['concert_slug', 'seat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_seats');
    }
};