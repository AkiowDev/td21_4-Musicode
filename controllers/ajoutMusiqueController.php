<?php
require_once __DIR__ . '/../models/insert_musique.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['demo-title'] ?? '';
    $auteur = $_POST['demo-artist'] ?? '';
    $min = $_POST['minutes'] ?? '';
    $sec = $_POST['seconds'] ?? '';
}

$duree = $min*60 + $sec;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && id='') {
    insert_musique($pdo, $nom, $auteur, $duree);
}

require_once __DIR__ . '/../views/ajoutMusiqueView.php';
?>