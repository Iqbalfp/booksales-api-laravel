<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::insert([
            ['name' => 'J.K. Rowling', 'photo' => 'jk.jpg', 'bio' => 'Author of Harry Potter.'],
            ['name' => 'George R.R. Martin', 'photo' => 'grrm.jpg', 'bio' => 'Author of Game of Thrones.'],
            ['name' => 'J.R.R. Tolkien', 'photo' => 'tolkien.jpg', 'bio' => 'Author of The Lord of the Rings.'],
            ['name' => 'Agatha Christie', 'photo' => 'agatha.jpg', 'bio' => 'Queen of mystery novels.'],
            ['name' => 'Stephen King', 'photo' => 'king.jpg', 'bio' => 'Master of horror stories.'],
        ]);
    }
}