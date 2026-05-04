<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Guest::create([
            'name' => 'Padil',
            'email' => 'padil@example.com',
            'password' => bcrypt('password'),
            'phone' => '08123456789',
            'identity_number' => '1234567890123456',
            'address' => 'Jl. Guest No. 1',
        ]);
    }
}
