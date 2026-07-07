<?php

function calculerDistanceEtPrix($depart, $arrivee) {
    $distance = round((strlen($depart) + strlen($arrivee)) / 4, 1);
    $prixEstime = 500 + ($distance * 300);

    return ['distance' => $distance, 'prixEstime' => $prixEstime];
}

function estimerPrix($depart, $arrivee) {
    return calculerDistanceEtPrix($depart, $arrivee);
}