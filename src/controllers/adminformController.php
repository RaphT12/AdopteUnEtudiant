<?php

use Models\Token;
use Models\Account;
use Models\Student;
use Models\Contract;
use Models\Level;
use Models\Speciality;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = new Token();
$siteacces = $token->getToken();
if ($_SESSION['token'] == '') {
    redirectTo('siteacces');
} elseif ($_SESSION['token'] != $siteacces['token']) {
    redirectTo('siteacces');
}

$role = $_SESSION['role'] ?? null;
$idCompteSession = $_SESSION['id_compte'] ?? null;
$targetStudentId = ($role != 1 && !empty($_GET['id'])) ? (int) $_GET['id'] : null;

// Modification si un id d'élève est passé (ex: admin) OU si l'étudiant (role 1) modifie sa propre fiche
$isEdit = ($targetStudentId !== null) || ($role == 1 && !empty($idCompteSession));

$contractModel   = new Contract();
$levelModel      = new Level();
$specialityModel = new Speciality();

$contrats    = $contractModel->getAll();
$niveaux     = $levelModel->getAll();
$specialites = $specialityModel->getAll();

$errors = [];
$success = false;
$currentStudent = null;
$targetAccountId = null;
$enregistrer = [];

// Chargement de l'élève à modifier
if ($isEdit) {
    $studentLookup = new Student();

    if ($targetStudentId !== null) {
        $studentLookup->setid($targetStudentId);
        $currentStudent = $studentLookup->getByStudent();
        $targetAccountId = $currentStudent['id_account'] ?? $studentLookup->getAccountIdByStudentId($targetStudentId);
    } elseif (!empty($idCompteSession)) {
        $studentLookup->setidAccount($idCompteSession);
        $currentStudent = $studentLookup->getByIdAccount();
        $targetAccountId = (int) $idCompteSession;
        $targetStudentId = $currentStudent['id_student'] ?? null;
    }

    if ($currentStudent && !empty($targetAccountId)) {
        $accountLookup = new Account();
        $currentAccount = $accountLookup->getById((int) $targetAccountId);

        $enregistrer = [
            'nom'        => $currentStudent['Lastname'] ?? '',
            'prenom'     => $currentStudent['Firstname'] ?? '',
            'bio'        => $currentStudent['Biography'] ?? '',
            'contrat'    => $currentStudent['id_contract'] ?? '',
            'niveau'     => $currentStudent['id_level'] ?? '',
            'specialite' => $currentStudent['id_speciality'] ?? '',
            'naissance'  => $currentStudent['Birthday'] ?? '',
            'email'      => $currentAccount['Email'] ?? '',
            'tel'        => $currentStudent['Phone'] ?? '',
            'ville'      => $currentStudent['City'] ?? '',
            'linkedin'   => $currentStudent['Linkedin'] ?? '',
            'github'     => $currentStudent['Github'] ?? '',
            'portfolio'  => $currentStudent['Portfolio'] ?? '',
            'photo'      => $currentStudent['picture'] ?? '',
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enregistrer = $_POST ?? [];
    unset($enregistrer['password']);
    if ($isEdit && $currentStudent) {
        $enregistrer['photo'] = $currentStudent['picture'] ?? '';
    }

    $student = new Student();

    // --- Infos élève ---
    try {
        $student->setLastname($_POST['nom'] ?? '');
    } catch (Exception $e) {
        $errors['nom'] = $e->getMessage();
    }

    try {
        $student->setFirstname($_POST['prenom'] ?? '');
    } catch (Exception $e) {
        $errors['prenom'] = $e->getMessage();
    }

    $hasNewPhoto = !empty($_FILES['photo']) && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if ($hasNewPhoto) {
        try {
            $student->setPhoto($_FILES['photo']);
        } catch (Exception $e) {
            $errors['photo'] = $e->getMessage();
        }
    } elseif ($isEdit && !empty($currentStudent['picture'])) {
        $student->setExistingPhoto($currentStudent['picture']);
    } else {
        $errors['photo'] = "La photo est obligatoire.";
    }

    try {
        $student->setBiography($_POST['bio'] ?? '');
    } catch (Exception $e) {
        $errors['bio'] = $e->getMessage();
    }

    try {
        $student->setIdContrat($_POST['contrat'] ?? '');
    } catch (Exception $e) {
        $errors['contrat'] = $e->getMessage();
    }

    try {
        $student->setIdNiveau($_POST['niveau'] ?? '');
    } catch (Exception $e) {
        $errors['niveau'] = $e->getMessage();
    }

    try {
        $student->setIdSpeciality($_POST['specialite'] ?? '');
    } catch (Exception $e) {
        $errors['specialite'] = $e->getMessage();
    }

    try {
        $student->setBirthday($_POST['naissance'] ?? '');
    } catch (Exception $e) {
        $errors['naissance'] = $e->getMessage();
    }

    try {
        $student->setPhone($_POST['tel'] ?? '');
    } catch (Exception $e) {
        $errors['tel'] = $e->getMessage();
    }

    try {
        $student->setCity($_POST['ville'] ?? '');
    } catch (Exception $e) {
        $errors['ville'] = $e->getMessage();
    }

    try {
        $student->setLinkedin($_POST['linkedin'] ?? '');
    } catch (Exception $e) {
        $errors['linkedin'] = $e->getMessage();
    }

    try {
        $student->setGithub($_POST['github'] ?? '');
    } catch (Exception $e) {
        $errors['github'] = $e->getMessage();
    }

    try {
        $student->setPortfolio($_POST['portfolio'] ?? '');
    } catch (Exception $e) {
        $errors['portfolio'] = $e->getMessage();
    }

    // --- Mode Modification (admin ou étudiant) vs Mode Ajout ---
    if ($isEdit) {
        if (empty($targetStudentId) || empty($targetAccountId)) {
            $errors['general'] = "Élève introuvable pour la modification.";
        }

        $account = new Account();
        try {
            $account->setemail($_POST['email'] ?? '');
        } catch (Exception $e) {
            $errors['email'] = $e->getMessage();
        }

        if (empty($errors)) {
            $okStudent = $student->updateById((int) $targetStudentId);
            $okAccount = $account->updateEmailById((int) $targetAccountId);

            if ($okStudent && $okAccount) {
                redirectTo('user?id=' . (int) $targetStudentId);
            } else {
                $errors['general'] = "Erreur lors de la modification.";
            }
        }
    } else {
        $account = new Account();

        try {
            $account->setemail($_POST['email'] ?? '');
        } catch (Exception $e) {
            $errors['email'] = $e->getMessage();
        }

        try {
            $account->setmdp($_POST['password'] ?? '');
        } catch (Exception $e) {
            $errors['password'] = $e->getMessage();
        }

        try {
            $account->setStudentRole();
        } catch (Exception $e) {
            $errors['general'] = $e->getMessage();
        }

        if (empty($errors)) {
            $idAccount = $account->create();
            if (!$idAccount) {
                $errors['general'] = "Erreur lors de la création du compte.";
            } else {
                $student->setAccountId($idAccount);
                $idStudent = $student->create();
                if ($idStudent) {
                    redirectTo('user?id=' . $idStudent);
                } else {
                    $errors['general'] = "Erreur lors de l'enregistrement de l'élève.";
                }
            }
        }
    }
}

render('adminform', false, [
    'errors'      => $errors,
    'success'     => $success,
    'enregistrer' => $enregistrer,
    'contrats'    => $contrats,
    'niveaux'     => $niveaux,
    'specialites' => $specialites,
    'isEdit'      => $isEdit,
]);
