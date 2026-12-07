<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Administrator CargoTrace',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun Logistics Operator
        User::updateOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Operator Logistik',
                'password' => Hash::make('password123'),
                'role' => 'operator',
            ]
        );

        // 3. Akun Customer
        User::updateOrCreate(
            ['email' => 'customer@cargotrace.com'],
            [
                'name' => 'Customer Utama',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );
    }
}