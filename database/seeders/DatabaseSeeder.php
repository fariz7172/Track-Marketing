<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Trip;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // Create Demo Drivers
        $drivers = [
            ['name' => 'Driver Andi', 'email' => 'andi@driver.com', 'phone' => '081234567891'],
            ['name' => 'Driver Budi', 'email' => 'budi@driver.com', 'phone' => '081234567892'],
            ['name' => 'Driver Citra', 'email' => 'citra@driver.com', 'phone' => '081234567893'],
        ];

        foreach ($drivers as $driver) {
            User::create([
                'name' => $driver['name'],
                'email' => $driver['email'],
                'password' => Hash::make('password'),
                'role' => 'driver',
                'phone' => $driver['phone'],
                'is_active' => true,
            ]);
        }

        // Create Demo Vehicles
        $vehicles = [
            ['name' => 'Avanza Putih', 'plate_number' => 'B 1234 ABC', 'type' => 'mobil', 'color' => 'Putih'],
            ['name' => 'Xenia Silver', 'plate_number' => 'B 5678 DEF', 'type' => 'mobil', 'color' => 'Silver'],
            ['name' => 'Beat Merah', 'plate_number' => 'B 9012 GHI', 'type' => 'motor', 'color' => 'Merah'],
            ['name' => 'NMAX Hitam', 'plate_number' => 'B 3456 JKL', 'type' => 'motor', 'color' => 'Hitam'],
            ['name' => 'Truk Box', 'plate_number' => 'B 7890 MNO', 'type' => 'truck', 'color' => 'Biru'],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }

        // Create Demo Trip (pending)
        Trip::create([
            'driver_id' => 2, // Driver Andi
            'vehicle_id' => 1, // Avanza Putih
            'title' => 'Pengiriman ke Mall Taman Anggrek',
            'destination_name' => 'Mall Taman Anggrek',
            'destination_lat' => -6.1783,
            'destination_lng' => 106.7930,
            'destination_address' => 'Jl. Letjen S. Parman, Slipi, Jakarta Barat',
            'status' => 'pending',
            'notes' => 'Kirim paket marketing ke booth Lantai 3',
        ]);
    }
}
