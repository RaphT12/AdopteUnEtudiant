<?php
require 'utils/utils.php';
require 'utils/splAutoload.php';

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$path = trim(substr($uri, strlen($base)), '/');

if ($path === '') {
	require 'controllers/indexController.php';
} else {
	$page = explode('/', $path)[0];
	$controlleur = 'controllers/' . $page . 'Controller.php';

	if (file_exists($controlleur)) {
		require $controlleur;
	} else {
		require 'views/404.php';
	}
}

ini_set('display_errors', '1');
error_reporting(E_ALL);
