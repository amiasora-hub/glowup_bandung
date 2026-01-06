<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin123@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas123@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Pengguna',
            'email' => 'pengguna123@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'warga',
        ]);
    }
}