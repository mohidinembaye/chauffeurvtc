<?php

function saisirAdresses() {
    $idPassager = (int) lireEntree("Identifiant passager : ");
    $depart = lireEntree("Adresse de depart : ");
    $arrivee = lireEntree("Adresse de destination : ");

    return ['idPassager' => $idPassager, 'depart' => $depart, 'arrivee' => $arrivee];
}
function afficherEstimation($distance, $prixEstime) {
    echo "\nDistance estimee : " . $distance . " km\n";
    echo "Prix estime : " . number_format($prixEstime, 0, ',', ' ') . " FCFA\n";
}
function afficherErreurs($errors) {
    echo "\n[ERREUR] " . implode(" - ", (array) $errors) . "\n";
}

function validerCommandePassager() {
    return strtoupper(lireEntree("Valider la commande ? (O/N) : ")) === 'O';
}
function afficherConfirmationCommande($reference) {
    echo "\n[OK] Course #" . $reference . " enregistree - Statut : EN_RECHERCHE\n";
    echo "Les chauffeurs a proximite ont ete notifies\n";
}
function saisirAcceptation() {
    $idCourse = (int) lireEntree("Identifiant de la course proposee : ");
    $idChauffeur = (int) lireEntree("Votre identifiant chauffeur : ");
    return ['idCourse' => $idCourse, 'idChauffeur' => $idChauffeur];
}
function afficherConfirmationAcceptation($chauffeur, $vehicule) {
    echo "\n[OK] Course acceptee - Statut : CHAUFFEUR_EN_ROUTE\n";
    echo "Chauffeur : " . $chauffeur['nom'] . "\n";
    echo "Vehicule : " . $vehicule['marque'] . " " . $vehicule['modele'] . " (" . $vehicule['immatriculation'] . ")\n";
    echo "Le passager a ete notifie\n";
}
function afficherConfirmationDemarrage() {
    echo "\n[OK] Course EN_COURS\n";
}
function saisirFinCourse() {
    return (int) lireEntree("Identifiant de la course terminee : ");
}
function afficherConfirmationFinCourse($montantDefinitif) {
    echo "\n[OK] Course TERMINEE\n";
    echo "Montant definitif : " . number_format($montantDefinitif, 0, ',', ' ') . " FCFA\n";
}