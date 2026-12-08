<?php

$routes = [
    'views/homeView.php' => __DIR__ . '/views/homeView.php',
    'views/accountView.php' => __DIR__ . '/views/accountView.php',
    'views/ajoutMusiqueView.php' => __DIR__ . '/views/ajoutMusiqueView.php',
    'views/connectedHomeView.php' => __DIR__ . '/views/connectedHomeView.php',
    'views/libraryView.php' => __DIR__ . '/views/libraryView.php',
    'views/loginView.php' => __DIR__ . '/controllers/loginController.php',
    'views/musicIDView.php' => __DIR__ . '/views/musicIDView.php',
    'views/registerView.php' => __DIR__ . '/views/registerView.php',
    'controllers/loginController.php' => __DIR__ . '/controllers/loginController.php',
];

$route = $_GET['route'] ?? '';
if ($route === '') {
    $route = 'views/homeView.php';
}

if (!is_string($route) || !isset($routes[$route])) {
    http_response_code(404);
    exit('Page introuvable.');
}

require $routes[$route];