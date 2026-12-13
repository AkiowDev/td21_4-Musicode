<?php

require_once __DIR__ . '/load_database.php';

function loadAccount(PDO $pdo, int $userId): ?array
{
    $statement = $pdo->prepare(
        "SELECT CONCAT_WS(' ', NULLIF(Prenom_User, ''), NULLIF(Nom_User, '')) AS display_name
         FROM Utilisateur
         WHERE Id_User = :user_id"
    );
    $statement->execute(['user_id' => $userId]);
    $account = $statement->fetch();

    return $account === false ? null : $account;
}

function updateAccount(
    PDO $pdo,
    int $userId,
    string $displayName,
    ?string $passwordHash
): void {
    $statement = $pdo->prepare(
        "UPDATE Utilisateur
         SET Nom_User = :display_name,
             Prenom_User = '',
             MDP_User = COALESCE(:password_hash, MDP_User)
         WHERE Id_User = :user_id"
    );
    $statement->execute([
        'display_name' => $displayName,
        'password_hash' => $passwordHash,
        'user_id' => $userId,
    ]);
}
