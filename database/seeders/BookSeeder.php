<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            [
                'title' => 'Laravel for Beginners',
                'description' => 'Panduan lengkap Laravel.',
                'price' => 120000,
                'stock' => 10,
                'cover_photo' => 'laravel.jpg',
                'genre_id' => 2,
                'author_id' => 2,
            ],
            [
                'title' => 'The Ancient World',
                'description' => 'Sejarah peradaban kuno.',
                'price' => 95000,
                'stock' => 5,
                'cover_photo' => 'ancient.jpg',
                'genre_id' => 4,
                'author_id' => 4,
            ],
            [
                'title' => 'Science Explained',
                'description' => 'Ilmu sains dengan bahasa sederhana.',
                'price' => 110000,
                'stock' => 8,
                'cover_photo' => 'science.jpg',
                'genre_id' => 3,
                'author_id' => 3,
            ],
            [
                'title' => 'Think Different',
                'description' => 'Buku inspiratif tentang berpikir kreatif.',
                'price' => 85000,
                'stock' => 15,
                'cover_photo' => 'think.jpg',
                'genre_id' => 5,
                'author_id' => 5,
            ],
            [
                'title' => 'Fictional Dreams',
                'description' => 'Kumpulan cerita fiksi terbaik.',
                'price' => 99000,
                'stock' => 12,
                'cover_photo' => 'dreams.jpg',
                'genre_id' => 1,
                'author_id' => 1,
            ],
        ]);
    }
}
