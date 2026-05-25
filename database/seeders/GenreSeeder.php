<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Fiksi', 'Non Fiksi', 'Agama'] as $nama) {
            Genre::firstOrCreate(
                ['nama' => $nama],
                ['gambar' => null]
            );
        }
    }
}
