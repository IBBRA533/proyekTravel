<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@travelku.com',
            'password' => Hash::make('password123'),
        ]);
        $admin->assignRole('admin');

        // 2. Membuat Akun Mitra Travel
        $mitra = User::create([
            'name' => 'Mitra Jaya Travel',
            'email' => 'mitra@travelku.com',
            'password' => Hash::make('password123'),
        ]);
        $mitra->assignRole('mitra');

        // 3. Membuat Akun Penumpang Biasa
        $penumpang = User::create([
            'name' => 'Budi Penumpang',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
        ]);
        $penumpang->assignRole('penumpang');
    }
}