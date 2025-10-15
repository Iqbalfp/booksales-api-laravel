<?php
require_once __DIR__ . '/../models/Author.php';

class AuthorController
{
    public function index()
    {
        $authorModel = new Author();
        $authors = $authorModel->getAllAuthors();
        include __DIR__ . '/../views/authorView.php';
    }
}
