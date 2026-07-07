<?php

function traiterEstimerCourse() {
    echo "\n=== Commander une course ===\n";
    $saisie = saisirAdresses();

    $estimation = estimerPrix($saisie['depart'], $saisie['arrivee']);
    afficherEstimation($estimation['distance'], $estimation['prixEstime']);

   
    return array_merge($saisie, $estimation);
}