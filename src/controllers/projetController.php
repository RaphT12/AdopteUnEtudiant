<?php

use Models\Project;
use Models\RoleProjet;
use Models\Student;
use Models\Token;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = new Token();
$siteacces = $token->getToken();
if (empty($_SESSION['token'])) {
    redirectTo('siteacces');
    exit;
} elseif ($_SESSION['token'] != $siteacces['token']) {
    redirectTo('siteacces');
    exit;
}

// Réservé aux administrateurs
if (($_SESSION['role'] ?? null) != 2) {
    redirectTo('connexion');
    exit;
}

$studentModel = new Student();
$roleModel    = new RoleProjet();

$etudiants = $studentModel->getAll();
$roles     = $roleModel->getAll();

$errors = [];
$enregistrer = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enregistrer = $_POST;

    $project = new Project();

    try {
        $project->setName($_POST['nom'] ?? '');
    } catch (Exception $e) {
        $errors['nom'] = $e->getMessage();
    }

    try {
        $project->setSubject($_POST['brief'] ?? '');
    } catch (Exception $e) {
        $errors['brief'] = $e->getMessage();
    }

    // --- Personnes sur le projet ---
    foreach ($_POST['contributors'] ?? [] as $personne) {
        try {
            $project->addParticipant(
                $personne['student'] ?? '',
                $personne['role'] ?? '',
                $personne['explanation'] ?? ''
            );
        } catch (Exception $e) {
            $errors['contributors'] = $e->getMessage();
        }
    }

    if (!$project->hasParticipants() && empty($errors['contributors'])) {
        $errors['contributors'] = "Ajoutez au moins une personne.";
    }

    // La photo est traitée en dernier : elle n'est copiée que si tout le reste est valide
    if (empty($errors)) {
        try {
            $project->setPhoto($_FILES['photo'] ?? null);
        } catch (Exception $e) {
            $errors['photo'] = $e->getMessage();
        }
    }

    if (empty($errors)) {
        try {
            $project->create();
            redirectTo('allproject');
            exit;
        } catch (Exception $e) {
            $errors['general'] = "Erreur lors de l'enregistrement du projet.";
        }
    }
}

render('projet', false, [
    'errors'      => $errors,
    'enregistrer' => $enregistrer,
    'etudiants'   => $etudiants,
    'roles'       => $roles,
]);