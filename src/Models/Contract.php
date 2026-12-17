<?php

namespace Models;

use Exception;
use PDO;

class Contract extends Database
{
	function getAll(){
		$sql = "SELECT * FROM `Contract`";
		$QueryExecute = $this->db->prepare($sql);
		$QueryExecute->execute();
		return $QueryExecute->fetchAll();
	}
}