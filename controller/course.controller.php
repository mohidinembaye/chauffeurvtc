<?php

function traiterEstimerCourse() {
    echo "\n=== Commander une course ===\n";
    $saisie = saisirAdresses();

    $estimation = estimerPrix($saisie['depart'], $saisie['arrivee']);
    afficherEstimation($estimation['distance'], $estimation['prixEstime']);

    if (!validerCommandePassager()) {
        echo "[OK] Commande annulee\n";
        return;
    }

    $donnees = array_merge($saisie, $estimation);

    $resultat = validateCommande($donnees);
    if ($resultat !== "ok") {
        afficherErreurs($resultat);
        return;
    }

    $reference = commanderCourseService($donnees);
    afficherConfirmationCommande($reference);
}
function traiterAccepterCourse() {
    echo "\n=== Accepter une course ===\n";
    $saisie = saisirAcceptation();

    $resultat = validateAcceptation($saisie['idCourse'], $saisie['idChauffeur']);
    if ($resultat !== "ok") {
        afficherErreurs($resultat);
        return;
    }

    $infos = accepterCourseService($saisie['idCourse'], $saisie['idChauffeur']);
    afficherConfirmationAcceptation($infos['chauffeur'], $infos['vehicule']);
}