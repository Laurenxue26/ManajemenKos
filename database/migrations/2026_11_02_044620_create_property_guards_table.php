<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_guards', function (Blueprint $table) {
            $table->id();

            // Properti tempat penjaga ditugaskan
            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            // Akun penjaga kos
            $table->foreignId('guard_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('assigned_at')->nullable();

            $table->timestamps();

            // Mencegah penjaga yang sama didaftarkan dua kali
            // pada properti yang sama
            $table->unique(['property_id', 'guard_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_guards');
    }
};