<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/models/musicModel.php';
require_once dirname(__DIR__) . '/models/load_library.php';

$submittedId = $_GET['id'] ?? null;
$musicId = is_string($submittedId)
    ? filter_var($submittedId, FILTER_VALIDATE_INT)
    : false;

if ($musicId === false || $musicId < 1) {
    http_response_code(404);
    exit('Cette musique est introuvable.');
}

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
    } else {
        $userId = $_SESSION['user_id'] ?? null;
        if (!is_int($userId) || $userId < 1) {
            error_log('Authenticated music page session has no valid user ID.');
            http_response_code(500);
            exit('La session du compte est invalide.');
        }

        if (empty($_SESSION['catalogue_csrf_token'])) {
            $_SESSION['catalogue_csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['catalogue_csrf_token'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAuthenticated) {
            header('Location: ' . $appBaseUrl . 'connexion', true, 303);
            exit;
        }

        $submittedToken = $_POST['csrf_token'] ?? '';
        if (
            !is_string($submittedToken)
            || !hash_equals($csrfToken, $submittedToken)
        ) {
            http_response_code(400);
            $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
        } elseif (($_POST['action'] ?? null) !== 'add_music') {
            http_response_code(400);
            $errorMessage = 'Action non reconnue.';
        } else {
            $added = addMusicToLibrary($pdo, $userId, $musicId);
            if ($added === null) {
                http_response_code(404);
                $errorMessage = 'Cette musique est introuvable.';
            } else {
                $_SESSION['library_success'] = $added
                    ? 'Le morceau a été ajouté à votre bibliothèque.'
                    : 'Ce morceau figure déjà dans votre bibliothèque.';
                header('Location: ' . $appBaseUrl . 'bibliotheque', true, 303);
                exit;
            }
        }
    } else {
        $errorMessage = null;
    }

    $music = loadMusicById($pdo, $musicId);
    if ($music === null) {
        http_response_code(404);
        exit('Cette musique est introuvable.');
    }
} catch (PDOException | RuntimeException $exception) {
    error_log('Music detail page failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('La fiche musique est indisponible pour le moment.');
}

require dirname(__DIR__) . '/views/musicIDView.php';
