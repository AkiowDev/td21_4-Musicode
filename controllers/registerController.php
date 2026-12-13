<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once dirname(__DIR__) . '/models/load_database.php';

if (empty($_SESSION['register_csrf_token'])) {
    $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
}

$errorMessage = null;
$displayName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken)
        || !hash_equals($_SESSION['register_csrf_token'], $submittedToken)
    ) {
        http_response_code(400);
        $errorMessage = 'Le formulaire a expiré. Veuillez réessayer.';
    } else {
        $submittedName = $_POST['display_name'] ?? '';
        $submittedEmail = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        if (
            !is_string($submittedName)
            || !is_string($submittedEmail)
            || !is_string($password)
            || !is_string($passwordConfirmation)
        ) {
            $errorMessage = 'Veuillez vérifier les informations saisies.';
        } else {
            $displayName = trim($submittedName);
            $email = trim($submittedEmail);

            if ($displayName === '' || mb_strlen($displayName, 'UTF-8') > 50) {
                $errorMessage = 'Le nom d’affichage doit contenir entre 1 et 50 caractères.';
            } elseif (
                mb_strlen($email, 'UTF-8') > 50
                || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            ) {
                $errorMessage = 'Veuillez saisir une adresse e-mail valide (50 caractères maximum).';
            } elseif (mb_strlen($password, 'UTF-8') < 8 || strlen($password) > 72) {
                $errorMessage = 'Le mot de passe doit contenir au moins 8 caractères et au maximum 72 octets.';
            } elseif ($password !== $passwordConfirmation) {
                $errorMessage = 'Les mots de passe ne correspondent pas.';
            } else {
                try {
                    $config = new PHPAuth\Config($pdo, 'config', 'sql', 'fr_FR');
                    $passwordHash = PHPAuth\Helpers::getHash($password, (int) $config->bcrypt_cost);

                    $statement = $pdo->prepare(
                        'INSERT INTO Utilisateur (Nom_User, Prenom_User, Mail_User, MDP_User)
                         VALUES (:display_name, \'\', :email, :password)'
                    );
                    $statement->execute([
                        'display_name' => $displayName,
                        'email' => $email,
                        'password' => $passwordHash,
                    ]);

                    $_SESSION['registration_success'] = 'Votre compte a été créé. Vous pouvez maintenant vous connecter.';
                    header('Location: ' . $appBaseUrl . 'connexion', true, 303);
                    exit;
                } catch (PDOException $exception) {
                    if (isset($exception->errorInfo[1]) && (int) $exception->errorInfo[1] === 1062) {
                        $errorMessage = 'Cette adresse e-mail est déjà utilisée.';
                    } else {
                        error_log('Account registration failed: ' . $exception->getMessage());
                        http_response_code(500);
                        $errorMessage = 'La création du compte est indisponible pour le moment.';
                    }
                } catch (RuntimeException $exception) {
                    error_log('Account password hashing failed: ' . $exception->getMessage());
                    http_response_code(500);
                    $errorMessage = 'La création du compte est indisponible pour le moment.';
                }
            }
        }
    }
}

require dirname(__DIR__) . '/views/registerView.php';
