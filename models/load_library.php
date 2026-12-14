<?php

require_once __DIR__ . '/load_database.php';

function getLibraryCollectionId(PDO $pdo, int $userId): int
{
    $statement = $pdo->prepare(
        'SELECT Id_Col
         FROM Collection
         WHERE Id_User = :user_id'
    );
    $statement->execute(['user_id' => $userId]);
    $collectionId = $statement->fetchColumn();

    if ($collectionId !== false) {
        return (int) $collectionId;
    }

    try {
        $statement = $pdo->prepare(
            'INSERT INTO Collection (Id_User)
             VALUES (:user_id)'
        );
        $statement->execute(['user_id' => $userId]);

        return (int) $pdo->lastInsertId();
    } catch (PDOException $exception) {
        if (!isset($exception->errorInfo[1]) || (int) $exception->errorInfo[1] !== 1062) {
            throw $exception;
        }

        $statement = $pdo->prepare(
            'SELECT Id_Col
             FROM Collection
             WHERE Id_User = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $collectionId = $statement->fetchColumn();

        if ($collectionId === false) {
            throw $exception;
        }

        return (int) $collectionId;
    }
}

function load_savedMusics(PDO $pdo, int $userId): array
{
    $requete = $pdo->prepare(
        'SELECT
            Musique.Id_Mus,
            Musique.Nom_Mus,
            Musique.Auteur_Mus,
            Musique.Duree_Mus,
            Musique.Album_Mus,
            Note.Note_Mus AS Valeur_Note
         FROM Collection
         INNER JOIN Contenu
            ON Contenu.Id_Col = Collection.Id_Col
         INNER JOIN Musique
            ON Musique.Id_Mus = Contenu.Id_Mus
         LEFT JOIN Note
            ON Note.Id_Mus = Musique.Id_Mus
            AND Note.Id_User = :user_id
         WHERE Collection.Id_User = :collection_user_id
         ORDER BY Musique.Nom_Mus, Musique.Id_Mus'
    );
    $requete->execute([
        'user_id' => $userId,
        'collection_user_id' => $userId,
    ]);

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

function addMusicToLibrary(PDO $pdo, int $userId, int $musicId): ?bool
{
    $statement = $pdo->prepare(
        'SELECT 1
         FROM Musique
         WHERE Id_Mus = :music_id'
    );
    $statement->execute(['music_id' => $musicId]);

    if ($statement->fetchColumn() === false) {
        return null;
    }

    $collectionId = getLibraryCollectionId($pdo, $userId);

    try {
        $statement = $pdo->prepare(
            'INSERT INTO Contenu (Id_Col, Id_Mus)
             VALUES (:collection_id, :music_id)'
        );
        $statement->execute([
            'collection_id' => $collectionId,
            'music_id' => $musicId,
        ]);
    } catch (PDOException $exception) {
        if (isset($exception->errorInfo[1]) && (int) $exception->errorInfo[1] === 1062) {
            return false;
        }

        throw $exception;
    }

    return true;
}

function updateLibraryRating(PDO $pdo, int $userId, int $musicId, int $rating): bool
{
    $statement = $pdo->prepare(
        'SELECT 1
         FROM Collection
         INNER JOIN Contenu
            ON Contenu.Id_Col = Collection.Id_Col
         WHERE Collection.Id_User = :user_id
           AND Contenu.Id_Mus = :music_id'
    );
    $statement->execute([
        'user_id' => $userId,
        'music_id' => $musicId,
    ]);

    if ($statement->fetchColumn() === false) {
        return false;
    }

    $statement = $pdo->prepare(
        'INSERT INTO Note (Id_User, Id_Mus, Note_Mus)
         VALUES (:user_id, :music_id, :rating)
         ON DUPLICATE KEY UPDATE Note_Mus = VALUES(Note_Mus)'
    );
    $statement->execute([
        'user_id' => $userId,
        'music_id' => $musicId,
        'rating' => $rating,
    ]);

    return true;
}

function removeMusicFromLibrary(PDO $pdo, int $userId, int $musicId): bool
{
    $collectionId = getLibraryCollectionId($pdo, $userId);
    $pdo->beginTransaction();

    try {
        $statement = $pdo->prepare(
            'DELETE FROM Contenu
             WHERE Id_Col = :collection_id
               AND Id_Mus = :music_id'
        );
        $statement->execute([
            'collection_id' => $collectionId,
            'music_id' => $musicId,
        ]);

        if ($statement->rowCount() === 0) {
            $pdo->commit();
            return false;
        }

        $statement = $pdo->prepare(
            'DELETE FROM Note
             WHERE Id_User = :user_id
               AND Id_Mus = :music_id'
        );
        $statement->execute([
            'user_id' => $userId,
            'music_id' => $musicId,
        ]);

        $pdo->commit();
        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}
