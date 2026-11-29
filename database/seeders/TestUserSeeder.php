<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;
use App\Models\User;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@innora.test'],
            [
                'name' => 'Super Admin INNORA',
                'phone' => '081111111111',
                'password' => bcrypt('12345678'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemilik@kos.test'],
            [
                'name' => 'Pemilik Kos',
                'phone' => '081234567890',
                'password' => bcrypt('12345678'),
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'penyewa@kos.test'],
            [
                'name' => 'Penyewa Kos',
                'phone' => '081234567892',
                'password' => bcrypt('12345678'),
                'role' => 'tenant',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'penjaga@kos.test'],
            [
                'name' => 'Penjaga Kos',
                'phone' => '081234567891',
                'password' => bcrypt('12345678'),
                'role' => 'guard',
                'is_active' => true,
            ]
        );

        if (SubscriptionPlan::count() === 0) {
            SubscriptionPlan::create([
                'name' => 'Starter',
                'price' => 150000,
                'duration_days' => 30,
                'max_properties' => 1,
                'max_rooms' => 15,
                'is_active' => true,
            ]);
            SubscriptionPlan::create([
                'name' => 'Pro',
                'price' => 350000,
                'duration_days' => 30,
                'max_properties' => 5,
                'max_rooms' => 100,
                'is_active' => true,
            ]);
            SubscriptionPlan::create([
                'name' => 'Enterprise',
                'price' => 750000,
                'duration_days' => 30,
                'max_properties' => 25,
                'max_rooms' => 500,
                'is_active' => true,
            ]);
        }
    }
}