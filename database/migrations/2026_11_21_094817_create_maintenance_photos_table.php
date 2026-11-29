
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('maintenance_report_id')
                ->constrained('maintenance_reports')
                ->cascadeOnDelete();

            // Siapa yang mengunggah foto
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Tahapan bukti foto
            $table->string('photo_type', 30);

            // Lokasi penyimpanan foto
            $table->string('photo_path');

            // Keterangan tambahan
            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['maintenance_report_id', 'photo_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_photos');
    }
};
