<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::insert([
            ['name' => 'Fiction', 'description' => 'Novel dan karya imajinatif'],
            ['name' => 'Technology', 'description' => 'Buku teknologi dan komputer'],
            ['name' => 'Science', 'description' => 'Ilmu pengetahuan umum'],
            ['name' => 'History', 'description' => 'Buku sejarah dunia'],
            ['name' => 'Philosophy', 'description' => 'Pemikiran dan filsafat'],
        ]);
    }
}
