<?php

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

use Models\Skills;
use Models\Student;

$student = new Student();
$skill = new Skills();
$erreurs = [];
$Skils = [];
$project = [];

try {
    $student->setid($_GET['id']);
    $skill->setid($_GET['id']);
    $Skils = $skill->getSkillByIdStudent();
    $etudiant = $student->getByStudent();
    $project = $student->getProjectBystudent();
} catch (Exception $e) {
    $erreurs['id'] = $e->getMessage();
}


render('user', false, [
    'student' => $etudiant,
    'skill' => $Skils,
    'project' => $project,
]);