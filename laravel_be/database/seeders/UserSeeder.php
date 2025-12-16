<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user@example.com'], // Cegah duplikasi jika sudah ada
            [
                'name' => 'User1',
                'password' => Hash::make('password123'), // ganti dengan yang aman
                'role' => 'user',
            ]
        );
    }
}
