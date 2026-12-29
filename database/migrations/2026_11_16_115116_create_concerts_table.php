<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concerts', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();
            $table->string('name');
            $table->string('artist');
            $table->string('location');
            $table->string('date');
            $table->string('time');
            $table->string('category');
            $table->unsignedBigInteger('price');

            $table->string('poster')->default('poster-one');
            $table->string('tag')->nullable();
            $table->string('poster_text')->nullable();
            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concerts');
    }
};