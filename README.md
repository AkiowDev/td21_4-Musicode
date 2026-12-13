# Musicode - TD21_4
Matheo Rousseau - Adrian Soska - Anouar Zouine

## Connexion

0. faire `composer config policy.advisories.block false` puis `composer install` OBLIGATOIREMENT
(les problèmes de sécurité sont normals <.< et ne jamais faire `composer update` )
1. Copier `.env.example` en `.env` et renseigner les identifiants MySQL.
2. Générer `PHP_AUTH_SITE_KEY` avec `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`.
3. Importer `creation.sql` dans MySQL.

La connexion utilise PHPAuth via la vue `auth_users`, qui adapte la table
`Utilisateur`. Les valeurs de `MDP_User` doivent être des hachages compatibles
avec `password_hash()` (par exemple bcrypt), et non des mots de passe en clair.
Sinon PHPAuth rejette l'essai de connexion.


À l’inscription, `registerController.php` appelle `PHPAuth\Helpers::getHash()`, qui utilise `password_hash()` avec bcrypt.
À la connexion, `loginController.php` appelle `$auth->login()`. PHPAuth vérifie le hash avec `password_verify()` et le renouvelle si nécessaire.
Le code du projet ne les appelle pas directement, mais PHPAuth les utilise en interne.