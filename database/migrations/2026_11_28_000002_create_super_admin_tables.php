<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('duration_days')->default(30);
            $table->integer('max_properties')->default(1);
            $table->integer('max_rooms')->default(20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('owner_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('subscription_plans')->cascadeOnDelete();
            $table->date('starts_at');
            $table->date('ends_at');
            $table->string('status', 20)->default('active');
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('owner_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->string('device_name', 120);
            $table->string('device_type', 40)->default('cctv');
            $table->string('serial_number', 100)->unique();
            $table->string('status', 20)->default('online');
            $table->timestamps();
        });

        Schema::create('short_links', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('title', 150)->nullable();
            $table->string('target_url', 500);
            $table->unsignedInteger('clicks')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('short_links');
        Schema::dropIfExists('owner_devices');
        Schema::dropIfExists('owner_subscriptions');
        Schema::dropIfExists('subscription_plans');
    }
};

