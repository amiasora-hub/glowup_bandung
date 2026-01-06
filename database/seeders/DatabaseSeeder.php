<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin Glow Up',
            'email' => 'admin@glowup.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $petugas = User::create([
            'name' => 'Petugas 1',
            'email' => 'petugas@glowup.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        $warga = User::create([
            'name' => 'Warga 1',
            'email' => 'warga@glowup.test',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);

        // Report 1 (pending)
        Report::create([
            'user_id' => $warga->id,
            'location_address' => 'Jl. Merdeka No. 45, Bandung',
            'latitude' => -6.914744,
            'longitude' => 107.609810,
            'waste_type' => 'organik',
            'description' => 'Tumpukan sampah organik di pinggir jalan.',
            'photo_path' => null,
            'status' => 'pending',
        ]);

        // Report 2 (scheduled) + schedule
        $report2 = Report::create([
            'user_id' => $warga->id,
            'location_address' => 'Jl. Gatot Subroto 88, Bandung',
            'latitude' => -6.925000,
            'longitude' => 107.634000,
            'waste_type' => 'plastik',
            'description' => 'Sampah plastik menumpuk dekat warung.',
            'photo_path' => null,
            'status' => 'scheduled',
        ]);

        Schedule::create([
            'report_id' => $report2->id,
            'officer_id' => $petugas->id,
            'pickup_date' => now()->addDay()->toDateString(),
            'pickup_time' => '08:00:00',
            'pickup_location' => $report2->location_address,
            'status' => 'scheduled',
        ]);
    }
}
