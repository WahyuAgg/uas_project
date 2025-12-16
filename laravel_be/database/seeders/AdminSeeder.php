<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // Cegah duplikasi jika sudah ada
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'), // ganti dengan yang aman
                'role' => 'admin',
            ]
        );
    }
}
