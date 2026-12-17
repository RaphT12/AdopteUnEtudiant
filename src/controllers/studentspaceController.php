<?php

use Models\Contract;
use Models\Level;
use Models\Speciality;
use Models\Student;
use Models\Token;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = new Token();
$siteacces = $token->getToken();
if($_SESSION['token'] == ''){
    redirectTo('siteacces');
}elseif($_SESSION['token'] != $siteacces['token']){
    redirectTo('siteacces');
}

$messageErreur = [];
$etudients = new Student();
$Level = new Level();
$Specialite = new Speciality();
$Contract = new Contract();
$listStudent = [];

if (empty($_GET['niveau']) && empty($_GET['spe']) && empty($_GET['contrat'])){
    $listStudent = $etudients->getAll();
}else{
    try {
        $etudients->setIdNiveau($_GET['niveau']);
    } catch (Exception $e) {
        $messageErreur['niveau'] = $e->getMessage();
    }

    try {
        $etudients->setIdSpeciality($_GET['spe']);
    } catch (Exception $e) {
        $messageErreur['spe'] = $e->getMessage();
    }

    try {
        $etudients->setIdContrat($_GET['contrat']);
    } catch (Exception $e) {
        $messageErreur['contrat'] = $e->getMessage();
    }

    $listStudent = $etudients->getWithFiltre();
    if(empty($listStudent)){
        $messageErreur['vide'] = "Nous avons rien trouver";
    }
}


render('studentspace', false, [
	'listeEtudiant' => $listStudent,
    'level' => $Level->getAll(),
    'specialite' => $Specialite->getAll(),
    'contrat' => $Contract->getAll(),
]);