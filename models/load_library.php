<?php

require_once __DIR__ . '/load_database.php';

function load_savedMusics($pdo, $Id_User){
    $requete = $pdo->prepare(
        "SELECT
            Musique.Id_Mus,
            Musique.Nom_Mus,
            Musique.Auteur_Mus,
            Musique.Duree_Mus,
            Musique.Album_Mus,
            Note.Id_User,
            Contenu.Id_Col

        FROM Note

        INNER JOIN Musique 
            ON Musique.Id_Mus=Note.Id_Mus
        INNER JOIN Contenu
            ON Musique.Id_Mus= Contenu.Id_Mus
            
        WHERE Note.Id_User = :connectedUser
        AND Contenu.Id_Col = :connectedUser
            "
    );
    $requete->execute([
        'connectedUser' => $Id_User
    ]);

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

$musiquesSauves = load_savedMusics($pdo, $Id_User);
?>