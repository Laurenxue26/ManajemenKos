<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Properti tempat kamar berada
            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->string('room_number', 20);
            $table->string('floor', 20)->nullable();

            $table->decimal('rent_price', 12, 2)->default(0);

            // vacant, occupied, maintenance
            $table->string('status', 20)->default('vacant');

            $table->timestamps();
            $table->softDeletes();

            // Nomor kamar tidak boleh duplikat dalam satu properti
            $table->unique(['property_id', 'room_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};