
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Informasi tiket
            $table->string('ticket_code')->unique();
            $table->string('concert_slug');
            $table->string('concert_name');
            $table->string('ticket_type');
            $table->string('seat', 5)->nullable();

            // Status tiket
            $table->string('status', 20)->default('valid');
            $table->timestamp('used_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
