<?php

$passagers = [
    ['id' => 1, 'nom' => 'Diop', 'telephone' => '771234567'],
    ['id' => 2, 'nom' => 'Fall', 'telephone' => '772345678'],
];
function existsPassager($idPassager) {
    global $passagers;
    foreach ($passagers as $passager) {
        if ($passager['id'] === $idPassager) {
            return true;
        }
    }
    return false;
}