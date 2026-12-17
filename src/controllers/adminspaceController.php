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

render('adminspace', false, [

]);