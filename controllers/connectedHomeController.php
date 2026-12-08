<?php
require_once __DIR__ . '/../models/load_musiqueAll.php';

function convert_duree($musique) {
    $duree_mus_sec = $musique;
    $duree_mus_min = 0;
    while ($duree_mus_sec>=60) {
        $duree_mus_min+=1;
        $duree_mus_sec-=60;
    }
    return "$duree_mus_min'$duree_mus_sec";
}

require_once __DIR__ . '/../views/connectedHomeView.php';

$Id_User = 1;
?>