<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/models/ajoutMusiqueModel.php';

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
    error_log('Add music authentication failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Le service d’ajout de musique est indisponible.');
}

if (empty($_SESSION['catalogue_csrf_token'])) {
    $_SESSION['catalogue_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['catalogue_csrf_token'];
$errorMessage = null;
$successMessage = $_SESSION['ajout_musique_success'] ?? null;
unset($_SESSION['ajout_musique_success']);

$title = '';
$artist = '';
$album = '';
$minutes = '3';
$seconds = '0';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (
        !is_string($submittedToken)
        || !hash_equals($csrfToken, $submittedToken)
    ) {
        http_response_code(400);
        $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
    } else {
        $submittedTitle = $_POST['title'] ?? null;
        $submittedArtist = $_POST['artist'] ?? null;
        $submittedAlbum = $_POST['album'] ?? null;
        $submittedMinutes = $_POST['minutes'] ?? null;
        $submittedSeconds = $_POST['seconds'] ?? null;

        if (
            !is_string($submittedTitle)
            || !is_string($submittedArtist)
            || !is_string($submittedAlbum)
            || !is_string($submittedMinutes)
            || !is_string($submittedSeconds)
        ) {
            http_response_code(422);
            $errorMessage = 'Veuillez vérifier les informations saisies.';
        } else {
            $title = trim($submittedTitle);
            $artist = trim($submittedArtist);
            $album = trim($submittedAlbum);
            $minutes = $submittedMinutes;
            $seconds = $submittedSeconds;
            $titleLength = preg_match_all('/./us', $title);
            $artistLength = preg_match_all('/./us', $artist);
            $albumLength = preg_match_all('/./us', $album);
            $minutesValue = filter_var($minutes, FILTER_VALIDATE_INT);
            $secondsValue = filter_var($seconds, FILTER_VALIDATE_INT);

            if (
                $titleLength === false
                || $titleLength < 1
                || $titleLength > 50
                || $artistLength === false
                || $artistLength < 1
                || $artistLength > 50
                || $albumLength === false
                || $albumLength > 50
                || $minutesValue === false
                || $minutesValue < 0
                || $minutesValue > 999
                || $secondsValue === false
                || $secondsValue < 0
                || $secondsValue > 59
                || ($minutesValue * 60 + $secondsValue) < 1
            ) {
                http_response_code(422);
                $errorMessage = 'Veuillez saisir un titre, un artiste et une durée valides.';
            } else {
                try {
                    addCatalogueMusic(
                        $pdo,
                        $title,
                        $artist,
                        $album === '' ? null : $album,
                        $minutesValue * 60 + $secondsValue
                    );
                } catch (PDOException $exception) {
                    error_log('Adding catalogue music failed: ' . $exception->getMessage());
                    http_response_code(500);
                    $errorMessage = 'La musique n’a pas pu être enregistrée.';
                }

                if ($errorMessage === null) {
                    $_SESSION['ajout_musique_success'] = 'La musique a été ajoutée au catalogue.';
                    header('Location: ' . $appBaseUrl . 'ajouter-musique', true, 303);
                    exit;
                }
            }
        }
    }
}

require dirname(__DIR__) . '/views/ajoutMusiqueView.php';
