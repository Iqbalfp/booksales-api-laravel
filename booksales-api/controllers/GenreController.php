<?php
require_once __DIR__ . '/../models/Genre.php';

class GenreController
{
    public function index()
    {
        $genreModel = new Genre();
        $genres = $genreModel->getAllGenres();
        include __DIR__ . '/../views/genreView.php';
    }
}
