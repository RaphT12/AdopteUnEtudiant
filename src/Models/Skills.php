<?php

namespace Models;

use Exception;
use PDO;

class Skills extends Database
{
    
    private $id_student;
    private $id_skills;

    function setid($values)
    {
        if($values == ""){
            throw new Exception("Id invalide");
        }
        $sql = "SELECT `id_student` FROM `student` WHERE `id_student` = :id_student";
        $query = $this->db->prepare($sql);
        $query->execute([':id_student' => $values]);
        
        if (!$query->fetch()) {
            throw new Exception("Id invalide");
        }

        $this->id_student = $values;
    }

    function getSkillByIdStudent(){
        $sql = "SELECT * FROM `avoir` 
                JOIN `skills` ON `avoir`.`id_skills` = `skills`.`id_skills`
                WHERE `id_student` = :id_student";
        $QueryExecute = $this->db->prepare($sql);
		$QueryExecute->execute(['id_student' => $this->id_student]);
		return $QueryExecute->fetchAll();    
    }

}