
<?php

require_once __DIR__ . '/load_database.php';

function load_savedMusics(PDO $pdo, int $userId): array
{
    $requete = $pdo->prepare(
        "SELECT
            Musique.Id_Mus,
            Musique.Nom_Mus,
            Musique.Auteur_Mus,
            Musique.Duree_Mus,
            Musique.Album_Mus,
            Note.Note_Mus AS Valeur_Note,
            Contenu.Id_Col

        FROM Contenu
        INNER JOIN Musique
            ON Musique.Id_Mus = Contenu.Id_Mus
        LEFT JOIN Note
            ON Musique.Id_Mus = Note.Id_Mus
            AND Note.Id_User = :connectedUser
            
        WHERE Contenu.Id_Col = :connectedCollection
        "
    );

    $requete->execute([
        'connectedUser' => $userId,
        'connectedCollection' => $userId
    ]);

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

?>
