
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_reports', function (Blueprint $table) {
            $table->id();

            // Properti dan kamar yang dilaporkan
            $table->foreignId('property_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('room_id')
                ->constrained()
                ->restrictOnDelete();

            // Penghuni yang membuat laporan
            $table->foreignId('reporter_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Kategori dan isi laporan
            $table->string('category', 50);
            $table->string('title', 150);
            $table->text('description');

            // Tingkat urgensi
            $table->string('urgency', 20)->default('normal');

            // Status laporan
            $table->string('status', 30)->default('pending');

            // Informasi penanganan
            $table->foreignId('assigned_guard_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Penilaian awal dan keputusan Owner
            $table->text('inspection_notes')->nullable();
            $table->text('owner_notes')->nullable();

            $table->timestamps();

            $table->index(['property_id', 'status']);
            $table->index(['room_id', 'created_at']);
            $table->index(['urgency', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_reports');
    }
};
