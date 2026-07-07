<?php

require_once 'utils/utils.php';
require_once 'model/course.model.php';
require_once 'model/passager.model.php';
require_once 'model/chauffeur.model.php';
require_once 'validator/course.validator.php';
require_once 'service/paiement.service.php';    
require_once 'service/course.service.php';
require_once 'view/view.course.php';
require_once 'controller/course.controller.php';
function afficherMenuPrincipal() {
    echo "\n===== VTC =====\n";
    echo "1. Espace Passager\n";
    echo "2. Espace Chauffeur\n";
    echo "0. Quitter\n";
}

function menuPassager() {
    $retour = false;
    while (!$retour) {
        echo "\n----- ESPACE PASSAGER -----\n";
        echo "1. Commander une course\n";
        echo "0. Retour\n";
        $choix = lireEntree("Votre choix : ");
        match ($choix) {
            '1' => traiterEstimerCourse(),
            '0' => $retour = true,
            default => print("[ERREUR] Choix invalide\n"),
        };
    }
}

function menuChauffeur() {
    $retour = false;
    while (!$retour) {
        echo "\n----- ESPACE CHAUFFEUR -----\n";
        echo "1. Accepter une course\n";
        echo "2. Demarrer la course\n";
        echo "3. Terminer la course\n";               
        echo "0. Retour\n";
        $choix = lireEntree("Votre choix : ");
        match ($choix) {
            '1' => traiterAccepterCourse(),
            '2' => traiterDemarrerCourse(),
            '3' => traiterTerminerCourse(),              
            '0' => $retour = true,
            default => print("[ERREUR] Choix invalide\n"),
        };
    }
}

$quitter = false;
while (!$quitter) {
    afficherMenuPrincipal();
    $choix = lireEntree("Votre choix : ");
    match ($choix) {
        '1' => menuPassager(),
        '2' => menuChauffeur(),
        '0' => $quitter = true,
        default => print("[ERREUR] Choix invalide\n"),
    };
}

echo "\nFermeture de l'application. A bientot !\n";