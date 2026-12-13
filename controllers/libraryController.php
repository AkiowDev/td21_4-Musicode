
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . $appBaseUrl . 'connexion', true, 303);
    exit;
}

require_once __DIR__ . '/../models/load_library.php';

$Id_User = (int) $_SESSION['user_id'];

$successMessage = null;
$errorMessage = null;
$musiquesSauves = load_savedMusics($pdo, $Id_User);

require_once __DIR__ . '/../views/libraryView.php';

?>
