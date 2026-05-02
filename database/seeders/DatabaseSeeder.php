<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat satu akun admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@hotelku.com',
            'password' => Hash::make('password123'), // Passwordnya adalah: password123
        ]);
    }
}