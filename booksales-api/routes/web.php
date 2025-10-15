<?php
// Routing sederhana seperti mini framework

$routes = [
    '/' => ['controller' => 'GenreController', 'method' => 'index'],
    '/genres' => ['controller' => 'GenreController', 'method' => 'index'],
    '/authors' => ['controller' => 'AuthorController', 'method' => 'index'],
];
