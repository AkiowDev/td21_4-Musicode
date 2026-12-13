<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/models/load_database.php';

$siteKey = $_ENV['PHP_AUTH_SITE_KEY'] ?? '';
if (strlen($siteKey) < 32) {
    error_log('PHP_AUTH_SITE_KEY must contain at least 32 characters.');
    http_response_code(500);
    exit('La configuration de l’authentification est incomplète.');
}

try {
    $config = new PHPAuth\Config($pdo, 'config', 'sql', 'fr_FR');
    $config->override('site_key', $siteKey);
    $config->override('table_users', 'auth_users');
    $config->override('uses_session', 1);

    $auth = new PHPAuth\Auth($pdo, $config);
} catch (PDOException | RuntimeException $exception) {
    error_log('PHPAuth initialization failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Le service de connexion est indisponible.');
}

if (empty($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
}

$errorMessage = null;
$successMessage = $_SESSION['registration_success'] ?? null;
unset($_SESSION['registration_success']);
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (
        !is_string($submittedToken)
        || !hash_equals($_SESSION['login_csrf_token'], $submittedToken)
    ) {
        http_response_code(400);
        $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
    } else {
        $submittedEmail = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($submittedEmail) || !is_string($password)) {
            $errorMessage = 'Adresse e-mail ou mot de passe incorrect.';
        } else {
            $email = trim($submittedEmail);
            try {
                $result = $auth->login($email, $password);
            } catch (PDOException | RuntimeException $exception) {
                error_log('PHPAuth login failed: ' . $exception->getMessage());
                http_response_code(500);
                $errorMessage = 'Le service de connexion est indisponible.';
                require dirname(__DIR__) . '/views/loginView.php';
                exit;
            }

            if ($result['error']) {
                $errorMessage = 'Adresse e-mail ou mot de passe incorrect.';
            } else {
                session_regenerate_id(true);
                $_SESSION['auth_hash'] = $result['hash'];
                $_SESSION['user_id'] = (int) $auth->getSessionUID($result['hash']);

                header('Location: ' . $appBaseUrl . 'catalogue', true, 303);
                exit;
            }
        }
    }
}

require dirname(__DIR__) . '/views/loginView.php';