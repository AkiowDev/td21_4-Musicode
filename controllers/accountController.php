<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/models/accountModel.php';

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

    if (!$auth->isLogged()) {
        unset($_SESSION['auth_hash'], $_SESSION['user_id']);
        header('Location: ' . $appBaseUrl . 'connexion', true, 303);
        exit;
    }
} catch (PDOException | RuntimeException $exception) {
    error_log('Account authentication failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Le service du compte est indisponible.');
}

$userId = $_SESSION['user_id'] ?? null;
if (!is_int($userId) || $userId < 1) {
    error_log('Authenticated session has no valid user ID.');
    http_response_code(500);
    exit('La session du compte est invalide.');
}

if (empty($_SESSION['account_csrf_token'])) {
    $_SESSION['account_csrf_token'] = bin2hex(random_bytes(32));
}
if (empty($_SESSION['catalogue_csrf_token'])) {
    $_SESSION['catalogue_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['account_csrf_token'];
$logoutCsrfToken = $_SESSION['catalogue_csrf_token'];
$errorMessage = null;
$successMessage = $_SESSION['account_success'] ?? null;
unset($_SESSION['account_success']);

try {
    $account = loadAccount($pdo, $userId);
    if ($account === null) {
        http_response_code(404);
        exit('Ce compte est introuvable.');
    }

    $displayName = $account['display_name'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $submittedToken = $_POST['csrf_token'] ?? '';
        $submittedName = $_POST['display_name'] ?? null;
        $password = $_POST['password'] ?? null;
        $passwordConfirmation = $_POST['password_confirmation'] ?? null;

        if (
            !is_string($submittedToken)
            || !hash_equals($csrfToken, $submittedToken)
        ) {
            http_response_code(400);
            $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
        } elseif (
            !is_string($submittedName)
            || !is_string($password)
            || !is_string($passwordConfirmation)
        ) {
            http_response_code(422);
            $errorMessage = 'Veuillez vérifier les informations saisies.';
        } else {
            $displayName = trim($submittedName);

            if ($displayName === '' || mb_strlen($displayName, 'UTF-8') > 50) {
                http_response_code(422);
                $errorMessage = 'Le nom d’affichage doit contenir entre 1 et 50 caractères.';
            } elseif (
                ($password === '') !== ($passwordConfirmation === '')
                || ($password !== '' && $password !== $passwordConfirmation)
            ) {
                http_response_code(422);
                $errorMessage = 'Les mots de passe ne correspondent pas.';
            } elseif (
                $password !== ''
                && (mb_strlen($password, 'UTF-8') < 8 || strlen($password) > 72)
            ) {
                http_response_code(422);
                $errorMessage = 'Le mot de passe doit contenir au moins 8 caractères et au maximum 72 octets.';
            } else {
                $passwordHash = null;
                if ($password !== '') {
                    $config = new PHPAuth\Config($pdo, 'config', 'sql', 'fr_FR');
                    $passwordHash = PHPAuth\Helpers::getHash(
                        $password,
                        (int) $config->bcrypt_cost
                    );
                }

                updateAccount($pdo, $userId, $displayName, $passwordHash);
                $_SESSION['account_success'] = 'Les informations de votre compte ont été mises à jour.';
                header('Location: ' . $appBaseUrl . 'compte', true, 303);
                exit;
            }
        }
    }
} catch (PDOException | RuntimeException $exception) {
    error_log('Account update failed: ' . $exception->getMessage());
    http_response_code(500);
    $errorMessage = 'La mise à jour du compte est indisponible pour le moment.';
}

require dirname(__DIR__) . '/views/accountView.php';
