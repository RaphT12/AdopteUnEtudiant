<?php

namespace Models;

class RoleProjet extends Database
{
    function getAll()
    {
        $sql = "SELECT * FROM `ProjectRole` ORDER BY `RoleName`";
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll();
    }
}
