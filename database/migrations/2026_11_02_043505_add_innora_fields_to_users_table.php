
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('name');

            $table->string('role', 20)
                ->default('tenant')
                ->after('password');

            $table->boolean('is_active')
                ->default(true);

            $table->boolean('must_change_password')
                ->default(false);

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();

            $table->dropColumn([
                'phone',
                'role',
                'is_active',
                'must_change_password',
            ]);
        });
    }
};
