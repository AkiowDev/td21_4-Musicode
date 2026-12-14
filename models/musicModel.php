<?php

require_once __DIR__ . '/load_database.php';

function loadMusicById(PDO $pdo, int $musicId): ?array
{
    $statement = $pdo->prepare(
        'SELECT Id_Mus, Nom_Mus, Auteur_Mus, Duree_Mus, Album_Mus
         FROM Musique
         WHERE Id_Mus = :music_id'
    );
    $statement->execute(['music_id' => $musicId]);
    $music = $statement->fetch(PDO::FETCH_ASSOC);

    return $music === false ? null : $music;
}
