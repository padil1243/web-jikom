<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'admin Pusaka',
            'email' => 'adminpusaka@gmail.com',
            'password' => bcrypt('pusaka123'),
            'role' => 'admin',
        ]);
    }
}
