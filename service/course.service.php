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

}   