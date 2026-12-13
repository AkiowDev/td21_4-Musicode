<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/models/catalogueModel.php';

$siteKey = $_ENV['PHP_AUTH_SITE_KEY'] ?? '';
if (strlen($siteKey) < 32) {
    error_log('PHP_AUTH_SITE_KEY must contain at least 32 characters.');
    http_response_code(500);
    exit('La configuration de l’authentification est incomplète.');
}

try {
    $authConfig = new PHPAuth\Config($pdo, 'config', 'sql', 'fr_FR');
    $authConfig->override('site_key', $siteKey);
    $authConfig->override('table_users', 'auth_users');
    $authConfig->override('uses_session', 1);
    $auth = new PHPAuth\Auth($pdo, $authConfig);
    $isAuthenticated = $auth->isLogged();

    if (!$isAuthenticated) {
        unset($_SESSION['auth_hash'], $_SESSION['user_id']);
    } elseif (empty($_SESSION['catalogue_csrf_token'])) {
        $_SESSION['catalogue_csrf_token'] = bin2hex(random_bytes(32));
    }

    $musicList = loadCatalogueMusic($pdo);
} catch (PDOException | RuntimeException $exception) {
    error_log('Home page catalogue failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Le catalogue est indisponible pour le moment.');
}

$errorMessage = null;
if ($isAuthenticated) {
    $csrfToken = $_SESSION['catalogue_csrf_token'];
    require dirname(__DIR__) . '/views/connectedHomeView.php';
    exit;
}

require dirname(__DIR__) . '/views/homeView.php';
