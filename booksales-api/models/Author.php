<?php
class Author
{
    public function getAllAuthors()
    {
        return [
            ["id" => 1, "name" => "J.K. Rowling", "photo" => "jk_rowling.jpg", "bio" => "Penulis Harry Potter"],
            ["id" => 2, "name" => "Isaac Asimov", "photo" => "asimov.jpg", "bio" => "Ahli robotik dan fiksi ilmiah"],
            ["id" => 3, "name" => "Jane Austen", "photo" => "austen.jpg", "bio" => "Penulis novel romantis klasik"],
            ["id" => 4, "name" => "Agatha Christie", "photo" => "christie.jpg", "bio" => "Ratu misteri dunia"],
            ["id" => 5, "name" => "Stephen King", "photo" => "king.jpg", "bio" => "Penulis horor terkenal"],
        ];
    }
}
