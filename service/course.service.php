<?php

function calculerDistanceEtPrix($depart, $arrivee) {
    $distance = round((strlen($depart) + strlen($arrivee)) / 4, 1);
    $prixEstime = 500 + ($distance * 300);

    return ['distance' => $distance, 'prixEstime' => $prixEstime];
}

function estimerPrix($depart, $arrivee) {
    return calculerDistanceEtPrix($depart, $arrivee);
}
function commanderCourseService($donnees) {
    $referenceCourse = insertCourse($donnees);

    $chauffeursProches = findProchesDisponibles($donnees['depart']);

    foreach ($chauffeursProches as $chauffeur) {
        notifierChauffeur($chauffeur['id'], $referenceCourse);
    }

    return $referenceCourse;
}
function accepterCourseService($idCourse, $idChauffeur) {
    affecterChauffeur($idCourse, $idChauffeur);
    modifierEtat($idCourse, STATUT_CHAUFFEUR_EN_ROUTE);

    $vehicule = getVehiculeChauffeur($idChauffeur);
    $chauffeur = obtenirChauffeurParId($idChauffeur);

    $passager = getPassagerCourse($idCourse);

    if ($passager !== null) {
        $message = "Chauffeur " . $chauffeur['nom'] . " en route - Vehicule : "
            . $vehicule['marque'] . " " . $vehicule['modele'] . " (" . $vehicule['immatriculation'] . ")";
        notifierPassager($passager['id'], $message);
    }

    return ['chauffeur' => $chauffeur, 'vehicule' => $vehicule];
}
function demarrerCourseService($idCourse) {
    modifierEtat($idCourse, STATUT_EN_COURS);
    return "ok";
}
function terminerCourseService($idCourse) {
    $montantDefinitif = calculerMontantDefinitif($idCourse);
    modifierEtat($idCourse, STATUT_TERMINEE);

    declencherFacturation($idCourse);

    return $montantDefinitif;
}