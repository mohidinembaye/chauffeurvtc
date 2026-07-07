<?php

$chauffeurs = [
    ['id' => 1, 'nom' => 'Sarr', 'statut' => 'DISPONIBLE', 'latitude' => 14.6928, 'longitude' => -17.4467,
     'vehicule' => ['immatriculation' => 'DK-1234-AA', 'marque' => 'Toyota', 'modele' => 'Corolla']],
    ['id' => 2, 'nom' => 'Gueye', 'statut' => 'DISPONIBLE', 'latitude' => 14.7100, 'longitude' => -17.4500,
     'vehicule' => ['immatriculation' => 'DK-5678-BB', 'marque' => 'Hyundai', 'modele' => 'Accent']],
];
function findProchesDisponibles($depart) {
    global $chauffeurs;
    $resultats = [];
    foreach ($chauffeurs as $chauffeur) {
        if ($chauffeur['statut'] === 'DISPONIBLE') {
            $resultats[] = $chauffeur;
        }
    }
    return $resultats;
}
function existsChauffeur($idChauffeur) {
    global $chauffeurs;
    foreach ($chauffeurs as $chauffeur) {
        if ($chauffeur['id'] === $idChauffeur) {
            return true;
        }
    }
    return false;
}
function obtenirChauffeurParId($idChauffeur) {
    global $chauffeurs;
    foreach ($chauffeurs as $chauffeur) {
        if ($chauffeur['id'] === $idChauffeur) {
            return $chauffeur;
        }
    }
    return null;
}

function getVehiculeChauffeur($idChauffeur) {
    $chauffeur = obtenirChauffeurParId($idChauffeur);
    return $chauffeur !== null ? $chauffeur['vehicule'] : null;
}