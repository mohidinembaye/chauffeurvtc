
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