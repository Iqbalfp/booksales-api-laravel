<?php
// Load file routes
require_once __DIR__ . '/routes/web.php';

// Ambil URL Path
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Jika route ditemukan
if (isset($routes[$path])) {
    $controllerName = $routes[$path]['controller'];
    $method = $routes[$path]['method'];

    require_once __DIR__ . "/controllers/{$controllerName}.php";

    $controller = new $controllerName();
    $controller->$method();
} else {
    http_response_code(404);
    echo "<h1>404 - Halaman tidak ditemukan</h1>";
}
