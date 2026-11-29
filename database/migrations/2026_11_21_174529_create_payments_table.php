<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi Invoice
            $table->foreignId('invoice_id')
                ->constrained()
                ->restrictOnDelete();

            // Identitas Pembayaran
            $table->string('payment_reference')->unique();

            // Detail Pembayaran
            $table->decimal('amount', 15, 2);
            $table->enum('payment_method', [
                'bank_transfer',
                'cash',
                'other',
            ])->default('bank_transfer');

            $table->dateTime('paid_at')->nullable();

            // Bukti Pembayaran
            $table->string('proof_path')->nullable();

            // Status Verifikasi
            $table->enum('status', [
                'waiting_verification',
                'verified',
                'rejected',
            ])->default('waiting_verification');

            // Verifikasi Owner
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('verified_at')->nullable();
            $table->text('verification_notes')->nullable();

            $table->timestamps();

            // Index
            $table->index(['invoice_id', 'status']);
            $table->index('paid_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
