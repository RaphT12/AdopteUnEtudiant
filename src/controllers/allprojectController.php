<?php

use Models\Contract;
use Models\Level;
use Models\Project;
use Models\Speciality;
use Models\Token;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = new Token();
$siteacces = $token->getToken();
if (empty($_SESSION['token']) || $_SESSION['token'] != $siteacces['token']) {
    redirectTo('siteacces');
}

$Level = new Level();
$Specialite = new Speciality();
$Contract = new Contract();
$projets = new Project();

$rawProjets = $projets->getAll();
$projetsGroupes = [];

foreach ($rawProjets as $row) {
    $idProj = (int) ($row['id_project'] ?? 0);
    $row['participants'] = $idProj > 0 ? $projets->getParticipantsByProjectId($idProj) : [];

    $nom = $row['ProjectName'] ?? 'Sans nom';
    $projetsGroupes[$nom][] = $row;
}

render('allproject', false, [
    'level'      => $Level->getAll(),
    'specialite' => $Specialite->getAll(),
    'contrat'    => $Contract->getAll(),
    'projet'     => $projetsGroupes,
]);