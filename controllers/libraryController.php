<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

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

    $userId = $_SESSION['user_id'] ?? null;
    if (!is_int($userId) || $userId < 1) {
        error_log('Authenticated library session has no valid user ID.');
        http_response_code(500);
        exit('La session du compte est invalide.');
    }

    if (empty($_SESSION['library_csrf_token'])) {
        $_SESSION['library_csrf_token'] = bin2hex(random_bytes(32));
    }
    if (empty($_SESSION['catalogue_csrf_token'])) {
        $_SESSION['catalogue_csrf_token'] = bin2hex(random_bytes(32));
    }

    $csrfToken = $_SESSION['library_csrf_token'];
    $logoutCsrfToken = $_SESSION['catalogue_csrf_token'];
    $successMessage = $_SESSION['library_success'] ?? null;
    unset($_SESSION['library_success']);
    $errorMessage = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $submittedToken = $_POST['csrf_token'] ?? '';
        if (
            !is_string($submittedToken)
            || !hash_equals($csrfToken, $submittedToken)
        ) {
            http_response_code(400);
            $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
        } else {
            $action = $_POST['action'] ?? null;
            $submittedMusicId = $_POST['id_music'] ?? null;
            $musicId = is_string($submittedMusicId)
                ? filter_var($submittedMusicId, FILTER_VALIDATE_INT)
                : false;

            if (
                !is_string($action)
                || !in_array($action, ['update_rating', 'remove_music'], true)
                || $musicId === false
                || $musicId < 1
            ) {
                http_response_code(400);
                $errorMessage = 'Action ou morceau invalide.';
            } elseif ($action === 'update_rating') {
                $submittedRating = $_POST['rating'] ?? null;
                $rating = is_string($submittedRating)
                    ? filter_var($submittedRating, FILTER_VALIDATE_INT)
                    : false;

                if ($rating === false || $rating < 0 || $rating > 5) {
                    http_response_code(422);
                    $errorMessage = 'La note doit être comprise entre 0 et 5.';
                } elseif (!updateLibraryRating($pdo, $userId, $musicId, $rating)) {
                    http_response_code(404);
                    $errorMessage = 'Ce morceau ne figure pas dans votre bibliothèque.';
                } else {
                    $_SESSION['library_success'] = 'La note a été mise à jour.';
                    header('Location: ' . $appBaseUrl . 'bibliotheque', true, 303);
                    exit;
                }
            } elseif (!removeMusicFromLibrary($pdo, $userId, $musicId)) {
                http_response_code(404);
                $errorMessage = 'Ce morceau ne figure pas dans votre bibliothèque.';
            } else {
                $_SESSION['library_success'] = 'Le morceau a été retiré de votre bibliothèque.';
                header('Location: ' . $appBaseUrl . 'bibliotheque', true, 303);
                exit;
            }
        }
    }

    $musiquesSauves = load_savedMusics($pdo, $userId);
} catch (PDOException | RuntimeException $exception) {
    error_log('Library operation failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('La bibliothèque est indisponible pour le moment.');
}

require dirname(__DIR__) . '/views/libraryView.php';
