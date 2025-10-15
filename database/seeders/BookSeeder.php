<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            ['title' => 'Harry Potter and the Sorcerer\'s Stone', 'author_id' => 1, 'year' => 1997, 'price' => 150000],
            ['title' => 'A Game of Thrones', 'author_id' => 2, 'year' => 1996, 'price' => 180000],
            ['title' => 'The Hobbit', 'author_id' => 3, 'year' => 1937, 'price' => 120000],
            ['title' => 'Murder on the Orient Express', 'author_id' => 4, 'year' => 1934, 'price' => 100000],
            ['title' => 'The Shining', 'author_id' => 5, 'year' => 1977, 'price' => 130000],
        ]);
    }
}

