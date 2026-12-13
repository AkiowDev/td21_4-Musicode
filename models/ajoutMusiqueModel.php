<?php

require_once __DIR__ . '/load_database.php';

function addCatalogueMusic(
    PDO $pdo,
    string $title,
    string $artist,
    ?string $album,
    int $durationSeconds
): void
{
    $statement = $pdo->prepare(
        'INSERT INTO Musique (Nom_Mus, Auteur_Mus, Album_Mus, Duree_Mus)
         VALUES (:title, :artist, :album, :duration)'
    );
    $statement->execute([
        'title' => $title,
        'artist' => $artist,
        'album' => $album,
        'duration' => $durationSeconds,
    ]);
}
