<?php
class Genre
{
    public function getAllGenres()
    {
        return [
            ["id" => 1, "name" => "Fantasy", "description" => "Dunia imajinatif dan sihir"],
            ["id" => 2, "name" => "Science Fiction", "description" => "Cerita teknologi masa depan"],
            ["id" => 3, "name" => "Romance", "description" => "Kisah cinta yang menyentuh"],
            ["id" => 4, "name" => "Mystery", "description" => "Cerita penuh teka-teki"],
            ["id" => 5, "name" => "Horror", "description" => "Kisah menyeramkan dan menegangkan"],
        ];
    }
}
