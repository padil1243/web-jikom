<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hotel;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua hotel yang sudah ada
        $hotels = Hotel::all();

        if ($hotels->isEmpty()) {
            $this->command->warn('Tidak ada hotel ditemukan. Silakan buat hotel terlebih dahulu.');
            return;
        }

        // Data manager untuk setiap hotel
        $managers = [
            [
                'name' => 'Manager Pusaka',
                'email' => 'manager.pusaka@hotel.com',
                'password' => 'manager123',
                'hotel_index' => 0, // Menggunakan hotel pertama
            ],
            [
                'name' => 'Manager Hotel 2',
                'email' => 'manager.hotel2@hotel.com',
                'password' => 'manager123',
                'hotel_index' => 1, // Menggunakan hotel kedua (jika ada)
            ],
            [
                'name' => 'Manager Hotel 3',
                'email' => 'manager.hotel3@hotel.com',
                'password' => 'manager123',
                'hotel_index' => 2, // Menggunakan hotel ketiga (jika ada)
            ],
        ];

        foreach ($managers as $managerData) {
            // Cek apakah hotel dengan index ada
            if (!isset($hotels[$managerData['hotel_index']])) {
                continue; // Skip jika hotel tidak ada
            }

            $hotel = $hotels[$managerData['hotel_index']];

            // Cek apakah email sudah terdaftar
            if (User::where('email', $managerData['email'])->exists()) {
                $this->command->info("Manager dengan email {$managerData['email']} sudah ada. Skip...");
                continue;
            }

            User::create([
                'name' => $managerData['name'],
                'email' => $managerData['email'],
                'password' => Hash::make($managerData['password']),
                'role' => 'manajer',
                'hotel_id' => $hotel->id,
            ]);

            $this->command->info("Manager '{$managerData['name']}' berhasil dibuat untuk hotel '{$hotel->name}'.");
        }
    }
}
