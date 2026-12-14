<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/models/catalogueModel.php';
require_once dirname(__DIR__) . '/models/load_library.php';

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

    if (empty($_SESSION['catalogue_csrf_token'])) {
        $_SESSION['catalogue_csrf_token'] = bin2hex(random_bytes(32));
    }

    $errorMessage = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $submittedToken = $_POST['csrf_token'] ?? '';
        if (
            !is_string($submittedToken)
            || !hash_equals($_SESSION['catalogue_csrf_token'], $submittedToken)
        ) {
            http_response_code(400);
            $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
        } elseif (($_POST['action'] ?? null) === 'add_music') {
            $submittedMusicId = $_POST['music_id'] ?? null;
            $musicId = is_string($submittedMusicId)
                ? filter_var($submittedMusicId, FILTER_VALIDATE_INT)
                : false;

            if ($musicId === false || $musicId < 1) {
                http_response_code(400);
                $errorMessage = 'Morceau invalide.';
            } else {
                $added = addMusicToLibrary($pdo, (int) $_SESSION['user_id'], $musicId);
                if ($added === null) {
                    http_response_code(404);
                    $errorMessage = 'Ce morceau est introuvable.';
                } else {
                    $_SESSION['library_success'] = $added
                        ? 'Le morceau a été ajouté à votre bibliothèque.'
                        : 'Ce morceau figure déjà dans votre bibliothèque.';
                    header('Location: ' . $appBaseUrl . 'bibliotheque', true, 303);
                    exit;
                }
            }
        } elseif (($_POST['action'] ?? null) !== 'logout') {
            http_response_code(400);
            $errorMessage = 'Action non reconnue.';
        } else {
            $sessionHash = $_SESSION[$authConfig->cookie_name] ?? '';
            if (
                !is_string($sessionHash)
                || $sessionHash === ''
                || !$auth->logout($sessionHash)
            ) {
                error_log('PHPAuth logout failed for the current session.');
                http_response_code(500);
                exit('La déconnexion est indisponible pour le moment.');
            }

            unset(
                $_SESSION['auth_hash'],
                $_SESSION['user_id'],
                $_SESSION['catalogue_csrf_token'],
                $_SESSION['library_csrf_token'],
                $_SESSION['account_csrf_token'],
                $_SESSION['login_csrf_token']
            );
            session_regenerate_id(true);
            header('Location: ' . $appBaseUrl . 'connexion', true, 303);
            exit;
        }
    }

    $musicList = loadCatalogueMusic($pdo);
} catch (PDOException | RuntimeException $exception) {
    error_log('Catalogue controller failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Le catalogue est indisponible pour le moment.');
}

$csrfToken = $_SESSION['catalogue_csrf_token'];
require dirname(__DIR__) . '/views/connectedHomeView.php';
