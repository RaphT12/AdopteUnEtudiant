<?php

use Models\Token;

session_start();

$token = new Token();
$siteAcces = $token->getToken();
$erreur = [];

if(!empty($_POST['token'])){

    if(password_verify($_POST['token'], $siteAcces['token'])){
        $_SESSION['token'] = $siteAcces['token'];
        redirectTo('index');
    }else{
        $erreur['token'] = "Vous avez entree le mauvais token";
    }
}

render('siteacces', false, [
    'erreurs' => $erreur,
]);
