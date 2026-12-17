<?php

namespace Models;

use Exception;
use PDO;

class Database
{
	protected $db;

	public function __construct()
	{
		try {
			$this->db = new PDO('mysql:host=127.0.0.1;port=8889;dbname=Adopte_Un_Etudient;charset=utf8', 'root', 'root');
		} catch (Exception $e) {
			die('Erreur : ' . $e->getMessage());
		}
	}

	public function __destruct()
	{
		$this->db = NULL;
	}
}
