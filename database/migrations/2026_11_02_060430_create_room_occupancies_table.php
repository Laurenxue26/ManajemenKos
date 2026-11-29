<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_occupancies', function (Blueprint $table) {
            $table->id();

            // Kamar yang ditempati
            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            // Akun tenant atau penghuni
            $table->foreignId('tenant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('check_in');
            $table->date('check_out')->nullable();

            // active atau completed
            $table->string('status', 20)->default('active');

            $table->timestamps();

            // Mempermudah pencarian riwayat penghuni
            $table->index(['room_id', 'status']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_occupancies');
    }
};