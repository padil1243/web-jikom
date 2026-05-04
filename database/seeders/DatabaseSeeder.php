<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('users')->insert([
                'name' => 'Admin2',
                'email' => 'admin2@mail.com',
                'password' => Hash::make('123456789'),
                'hotel_id' => 2,
                'role' => 'admin'

        ]);

        $this->call(GuestSeeder::class);
        $this->call(ManagerSeeder::class);
    }
}
