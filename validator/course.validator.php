
<?php

function validateCommande($donnees) {
    if (empty($donnees['idPassager'])) {
        return ["L'identifiant passager est obligatoire"];
    }
    if (empty($donnees['depart']) || empty($donnees['arrivee'])) {
        return ["Les adresses de depart et d'arrivee sont obligatoires"];
    }

    if (!existsPassager($donnees['idPassager'])) {
        return ["passager" => "Ce passager n'existe pas"];
    }

    return "ok";
}
function validateAcceptation($idCourse, $idChauffeur) {
    if (empty($idCourse) || empty($idChauffeur)) {
        return ["L'identifiant de course et de chauffeur sont obligatoires"];
    }

    if (!existsCourse($idCourse)) {
        return ["course" => "Cette course n'existe pas"];
    }

    $etat = verifierEtat($idCourse);
    if ($etat !== STATUT_EN_RECHERCHE) {
        return ["etat" => "Cette course n'est plus au statut EN_RECHERCHE (statut actuel : " . $etat . ")"];
    }

    if (!existsChauffeur($idChauffeur)) {
        return ["chauffeur" => "Ce chauffeur n'existe pas"];
    }

    return "ok";
}
function validateDemarrage($idCourse) {
    if (empty($idCourse)) {
        return ["L'identifiant de course est obligatoire"];
    }
    if (!existsCourse($idCourse)) {
        return ["course" => "Cette course n'existe pas"];
    }
    $etat = verifierEtat($idCourse);
    if ($etat !== STATUT_CHAUFFEUR_EN_ROUTE) {
        return ["etat" => "La course n'est pas au statut CHAUFFEUR_EN_ROUTE (statut actuel : " . $etat . ")"];
    }
    return
     "ok";
}
function validateFinCourse($idCourse) {
    if (empty($idCourse)) {
        return ["L'identifiant de course est obligatoire"];
    }
    if (!existsCourse($idCourse)) {
        return ["course" => "Cette course n'existe pas"];
    }
    $etat = verifierEtat($idCourse);
    if ($etat !== STATUT_EN_COURS) {
        return ["etat" => "La course n'est pas au statut EN_COURS (statut actuel : " . $etat . ")"];
    }
    return "ok";
}