<?php

require_once __DIR__ . '/load_database.php';

function insert_musique($pdo, $nom, $auteur, $duree) {
    $requete = $pdo->prepare(
        "INSERT INTO musique (Nom_Mus, Auteur_Mus, Duree_Mus, Album_Mus) VALUES
            ($nom, $auteur, $duree, '');");
}

?>