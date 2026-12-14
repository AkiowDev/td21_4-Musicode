<?php

$routes = [
    '' => __DIR__ . '/controllers/homeController.php',
    'connexion' => __DIR__ . '/controllers/loginController.php',
    'inscription' => __DIR__ . '/controllers/registerController.php',
    'catalogue' => __DIR__ . '/controllers/catalogueController.php',
    'compte' => __DIR__ . '/controllers/accountController.php',
    'ajouter-musique' => __DIR__ . '/controllers/ajoutMusiqueController.php',
    'bibliotheque' => __DIR__ . '/controllers/libraryController.php',
    'musique' => __DIR__ . '/controllers/musicIDController.php',
    'views/homeView.php' => __DIR__ . '/controllers/homeController.php',
    'views/accountView.php' => __DIR__ . '/controllers/accountController.php',
    'views/ajoutMusiqueView.php' => __DIR__ . '/controllers/ajoutMusiqueController.php',
    'views/connectedHomeView.php' => __DIR__ . '/controllers/catalogueController.php',
    'views/libraryView.php' => __DIR__ . '/controllers/libraryController.php',
    'views/loginView.php' => __DIR__ . '/controllers/loginController.php',
    'views/musicIDView.php' => __DIR__ . '/controllers/musicIDController.php',
    'views/registerView.php' => __DIR__ . '/controllers/registerController.php',
    'controllers/loginController.php' => __DIR__ . '/controllers/loginController.php',
];

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$projectDirectory = rtrim($scriptDirectory, '/');
$appBaseUrl = ($projectDirectory === '' ? '' : $projectDirectory) . '/';

$route = $_GET['route'] ?? '';

if (!is_string($route) || !isset($routes[$route])) {
    http_response_code(404);
    exit('Page introuvable.');
}

require $routes[$route];