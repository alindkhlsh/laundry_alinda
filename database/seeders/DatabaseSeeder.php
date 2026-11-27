<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@laundryalinda.com'],
            [
                'name' => 'Alinda',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@laundryalinda.com'],
            [
                'name' => 'Kasir',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );
    }
}
