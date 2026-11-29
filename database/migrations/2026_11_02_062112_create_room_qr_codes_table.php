<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_qr_codes', function (Blueprint $table) {
            $table->id();

            // Kamar yang terhubung dengan QR Code
            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            // Token acak yang digunakan untuk mengenali kamar
            $table->string('token_hash', 64)->unique();

            $table->boolean('is_active')->default(true);

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_rotated_at')->nullable();

            $table->timestamps();

            // Satu kamar hanya memiliki satu QR aktif
            $table->unique('room_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_qr_codes');
    }
};