<?php

use Models\Account;
use Models\Token;

session_start();

$token = new Token();
$siteacces = $token->getToken();
if($_SESSION['token'] == ''){
    redirectTo('siteacces');
}elseif($_SESSION['token'] != $siteacces['token']){
    redirectTo('siteacces');
}

$compte = new Account();
$erreurs = [];

if(!empty($_POST['email']) && !empty($_POST['password'])){

    try {
        $compte->setemail($_POST['email']);
    } catch (Exception $e) {
        $erreurs['email'] = $e->getMessage();
    }

    try{
        $compte->setmdp($_POST['password']);
    }catch (Exception $e){
        $erreurs['password'] = $e->getMessage();
    }

    if(empty($erreurs)){
        $comptes = $compte->getAll();
        $CompteTrouver = false;
        foreach($comptes as $unCompte){
            if($unCompte['Email'] === $_POST['email']) {
                $CompteTrouver = true;
                if(password_verify($_POST['password'], $unCompte['Password'])){
                    $_SESSION['id_compte'] = $unCompte['id_account'];
                    $_SESSION['role'] = $unCompte['id_websiterole'];
                    if($_SESSION['role'] == 1){
                        redirectTo("studentspace");
                    }else{
                        redirectTo("adminspace");
                    }
                    exit;
                }else{
                    $erreurs['password'] = "Le mot de passe est incorrecte";
                }
                break;
            }
        }
        if (!$CompteTrouver) {
            $erreurs['introuvable'] = "Le compte est introuvable";
        }
    }
}


render('connexion', false, [
	'erreur' => $erreurs,
]);