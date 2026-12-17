<?php

namespace Models;

use Exception;
use PDO;

class Token extends Database{

    function getToken()
    {
        $sql = "SELECT `token` FROM `token`";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute();
        return $QueryExecute->fetch();
    }
}