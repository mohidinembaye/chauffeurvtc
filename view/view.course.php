<?php

function saisirAdresses() {
    $idPassager = (int) lireEntree("Identifiant passager : ");
    $depart = lireEntree("Adresse de depart : ");
    $arrivee = lireEntree("Adresse de destination : ");

    return ['idPassager' => $idPassager, 'depart' => $depart, 'arrivee' => $arrivee];
}