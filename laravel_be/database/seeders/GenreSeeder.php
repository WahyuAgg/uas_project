<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre; // pastikan model Genre di-import

class GenreSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel genres.
     */
    public function run(): void
    {
        $genres = [
            ['name' => 'Action'],
            ['name' => 'Adventure'],
            ['name' => 'Drama'],
            ['name' => 'Comedy'],
            ['name' => 'Science Fiction'],
        ];

        foreach ($genres as $genre) {
            Genre::updateOrCreate(['name' => $genre['name']], $genre);
        }
    }
}
