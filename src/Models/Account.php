<?php

namespace Models;

use Exception;
use PDO;

class Account extends Database
{
    private $id;
    private $email;
    private $password;
    private $idRole;

    function setid($values)
    {
        if (empty($values)) {
            throw new Exception("Id invalide");
        }
        $sql = "SELECT `id_account` FROM `account` WHERE `id_account` = :id";
        $query = $this->db->prepare($sql);
        $query->execute([':id' => $values]);

        if (!$query->fetch()) {
            throw new Exception("Id invalide");
        }

        $this->id = $values;
    }

    function setemail($values)
    {
        $values = trim((string) $values);
        if ($values === '') {
            throw new Exception("L'email est obligatoire.");
        } elseif (!filter_var($values, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'email n'est pas valide.");
        } elseif (mb_strlen($values) > 50) {
            throw new Exception("L'email ne doit pas contenir plus de 50 caractères.");
        }

        $this->email = $values;
    }

    function setmdp($values)
    {
        $values = (string) $values;
        if ($values === '') {
            throw new Exception("Le mot de passe est obligatoire.");
        } elseif (mb_strlen($values) < 8 || mb_strlen($values) > 50) {
            throw new Exception("Le mot de passe doit contenir entre 8 et 50 caractères.");
        } elseif (!preg_match('/[a-zA-Z]/', $values)) {
            throw new Exception("Le mot de passe doit contenir au moins une lettre.");
        } elseif (!preg_match('/[0-9]/', $values)) {
            throw new Exception("Le mot de passe doit contenir au moins un chiffre.");
        }

        $this->password = password_hash($values, PASSWORD_DEFAULT);
    }

    function setIdRole($values)
    {
        if (empty($values)) {
            throw new Exception("Rôle invalide.");
        }

        $sql = "SELECT `id_websiterole` FROM `WebsiteRole` WHERE `id_websiterole` = :id_role";
        $query = $this->db->prepare($sql);
        $query->execute([':id_role' => $values]);

        if (!$query->fetch()) {
            throw new Exception("Rôle invalide.");
        }

        $this->idRole = $values;
    }

    function setStudentRole()
    {
        $sql = "SELECT `id_websiterole` FROM `WebsiteRole` WHERE LOWER(`RoleName`) IN ('etudiant', 'étudiant', 'student') LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->execute();
        $role = $query->fetch();

        if (!$role) {
            throw new Exception("Le rôle étudiant est introuvable en base.");
        }

        $this->idRole = $role['id_websiterole'];
    }

    function create()
    {
        $sql = "INSERT INTO `account` (`Email`, `Password`, `id_websiterole`)
                VALUES (:email, :password, :id_websiterole)";
        $query = $this->db->prepare($sql);
        $query->execute([
            ':email'          => $this->email,
            ':password'       => $this->password,
            ':id_websiterole' => $this->idRole,
        ]);

        return (int) $this->db->lastInsertId();
    }

    function getAll()
    {
        $sql = "SELECT * FROM `account`";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute();
        return $QueryExecute->fetchAll();
    }

    function deleteById(int $id): bool
    {
        $sql = "DELETE FROM `account` WHERE `id_account` = :id";
        $query = $this->db->prepare($sql);
        return $query->execute([':id' => $id]);
    }
    function getById(int $id)
    {
        $sql = "SELECT `id_account`, `Email`, `id_websiterole` FROM `account` WHERE `id_account` = :id";
        $query = $this->db->prepare($sql);
        $query->execute([':id' => $id]);
        return $query->fetch();
    }

    function updateEmailById(int $id): bool
    {
        $sql = "UPDATE `account` SET `Email` = :email WHERE `id_account` = :id";
        $query = $this->db->prepare($sql);
        return $query->execute([
            ':email' => $this->email,
            ':id'    => $id,
        ]);
    }
}
