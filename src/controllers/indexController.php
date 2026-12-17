<?php
session_start();

use Models\Student;
use Models\Token;

$token = new Token();
$siteacces = $token->getToken();
if($_SESSION['token'] == ''){
    redirectTo('siteacces');
}elseif($_SESSION['token'] != $siteacces['token']){
    redirectTo('siteacces');
}

$student = new Student();
$ListeEtudients = $student->getAll();

if(!empty($_GET['choix']) && $_GET['choix'] == 'deconnecter'){
    $_SESSION['id_compte'] = '';
    $_SESSION['role'] = '';
    redirectTo('index');
}

// recuperer 4 etudient aleatoirement
shuffle($ListeEtudients); 
$quatreEtudiants = array_slice($ListeEtudients, 0, 4);


render('index', false, [
	'ListeEtudients' => $student->getAll(),
    'QuatreEtudiants' => $quatreEtudiants,
]);
