<?php

namespace Models;

use Exception;
use PDO;

class Speciality extends Database
{
	function getAll(){
		$sql = "SELECT * FROM `Speciality`";
		$QueryExecute = $this->db->prepare($sql);
		$QueryExecute->execute();
		return $QueryExecute->fetchAll();
	}
}