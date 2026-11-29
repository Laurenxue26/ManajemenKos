
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('maintenance_report_id')
                ->constrained('maintenance_reports')
                ->cascadeOnDelete();

            // Pengguna yang melakukan perubahan
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Status sebelum dan sesudah perubahan
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);

            // Catatan perubahan
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['maintenance_report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_status_histories');
    }
};
