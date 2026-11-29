<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Identitas Invoice
            $table->string('invoice_number')->unique();

            // Relasi Properti, Kamar, dan Tenant
            $table->foreignId('property_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('room_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('tenant_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Periode Tagihan
            $table->date('billing_period_start');
            $table->date('billing_period_end');
            $table->date('issued_at');
            $table->date('due_date');

            // Rincian Tagihan
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();

            // Status Invoice
            $table->enum('status', [
                'unpaid',
                'waiting_verification',
                'paid',
                'rejected',
                'overdue',
            ])->default('unpaid');

            // Catatan
            $table->text('owner_notes')->nullable();

            $table->timestamps();

            // Index
            $table->index(['tenant_id', 'status']);
            $table->index(['property_id', 'status']);
            $table->index(['due_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
