<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::insert([
            ['name' => 'John Doe', 'photo' => 'john.jpg', 'bio' => 'Penulis novel terkenal.'],
            ['name' => 'Jane Smith', 'photo' => 'jane.jpg', 'bio' => 'Ahli teknologi web.'],
            ['name' => 'Albert Newton', 'photo' => 'albert.jpg', 'bio' => 'Ilmuwan dan penulis sains.'],
            ['name' => 'Emily Carter', 'photo' => 'emily.jpg', 'bio' => 'Penulis buku sejarah.'],
            ['name' => 'Socrates', 'photo' => 'socrates.jpg', 'bio' => 'Filsuf Yunani klasik.'],
        ]);
    }
}
