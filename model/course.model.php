<?php

$courses = [];

const STATUT_EN_RECHERCHE = "EN_RECHERCHE";
const STATUT_CHAUFFEUR_EN_ROUTE = "CHAUFFEUR_EN_ROUTE";
const STATUT_EN_COURS = "EN_COURS";
const STATUT_TERMINEE = "TERMINEE";
const STATUT_PAYEE = "PAYEE";

function insertCourse($donnees) {
    global $courses;
    $course = [
        'id' => genererId($courses),
        'passagerId' => $donnees['idPassager'],
        'depart' => $donnees['depart'],
        'arrivee' => $donnees['arrivee'],
        'distance' => $donnees['distance'],
        'prixEstime' => $donnees['prixEstime'],
        'statut' => STATUT_EN_RECHERCHE,
    ];
    $courses[] = $course;
    return $course['id'];
}

$notifications = [];

function notifierChauffeur($idChauffeur, $idCourse) {
    global $notifications;
    $notifications[] = [
        'id' => genererId($notifications),
        'destinataire' => $idChauffeur,
        'message' => "Nouvelle course #" . $idCourse . " disponible pres de vous",
        'type' => 'COURSE',
    ];
}
function obtenirCourseParId($idCourse) {
    global $courses;
    foreach ($courses as $course) {
        if ($course['id'] === $idCourse) {
            return $course;
        }
    }
    return null;
}

function existsCourse($idCourse) {
    return obtenirCourseParId($idCourse) !== null;
}

function verifierEtat($idCourse) {
    $course = obtenirCourseParId($idCourse);
    return $course !== null ? $course['statut'] : null;
}
function affecterChauffeur($idCourse, $idChauffeur) {
    global $courses;
    foreach ($courses as &$course) {
        if ($course['id'] === $idCourse) {
            $course['chauffeurId'] = $idChauffeur;
            return "ok";
        }
    }
    return "Course introuvable";
}

function modifierEtat($idCourse, $nouvelEtat) {
    global $courses;
    foreach ($courses as &$course) {
        if ($course['id'] === $idCourse) {
            $course['statut'] = $nouvelEtat;
            return "ok";
        }
    }
    return "Course introuvable";
}
function notifierPassager($idPassager, $message) {
    global $notifications;
    $notifications[] = [
        'id' => genererId($notifications),
        'destinataire' => $idPassager,
        'message' => $message,
        'type' => 'COURSE',
    ];
}
function calculerMontantDefinitif($idCourse) {
    global $courses;
    foreach ($courses as &$course) {
        if ($course['id'] === $idCourse) {
            $course['montantDefinitif'] = $course['prixEstime'];
            return $course['montantDefinitif'];
        }
    }
    return 0;
}