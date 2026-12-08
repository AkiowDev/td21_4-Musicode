<?php

require_once __DIR__ . '/load_database.php';

function loadMusiques($pdo){
    $requete = $pdo->prepare(
        "SELECT
            Musique.Id_Mus,
            Musique.Nom_Mus,
            Musique.Auteur_Mus,
            Musique.Duree_Mus,
            Musique.Album_Mus
        
        FROM Musique
        
        ORDER BY Musique.Nom_Mus ASC;"
    );
    
    $requete->execute();

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

$musiques = loadMusiques($pdo);
?>