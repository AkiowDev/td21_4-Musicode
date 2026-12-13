<?php

require_once __DIR__ . '/load_database.php';

function loadCatalogueMusic(PDO $pdo): array
{
    $statement = $pdo->query(
        'SELECT Id_Mus, Nom_Mus, Auteur_Mus, Duree_Mus, Album_Mus
         FROM Musique
         ORDER BY Nom_Mus, Id_Mus'
    );

    return $statement->fetchAll();
}
?>