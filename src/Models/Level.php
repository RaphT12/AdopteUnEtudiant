<?php

namespace Models;

use Exception;
use PDO;

class Level extends Database
{
	function getAll(){
		$sql = "SELECT * FROM `Level`";
		$QueryExecute = $this->db->prepare($sql);
		$QueryExecute->execute();
		return $QueryExecute->fetchAll();
	}
}