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