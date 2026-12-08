<?php
require_once __DIR__ . '/../models/load_musiqueAll.php';

function convert_duree() {
    $duree_mus_sec = $musiques($row(['Duree_Mus']));
    $duree_mus_min = 0;
    while ($duree_mus_sec>=60) {
        $duree_mus_min+=1;
        $duree_mus_sec-=60;
    }
    return $duree_mus_min;
}

require_once __DIR__ . '/../views/homeView.php';
?>