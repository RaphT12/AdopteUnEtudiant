<?php

namespace Models;

use Exception;
use PDO;

class Project extends Database
{

    private $name;
    private $subject;
    private $photo;
    private $participants = [];

    function setName($values)
    {
        $values = trim((string) $values);
        if ($values === '') {
            throw new Exception("Le nom du projet est obligatoire.");
        } elseif (mb_strlen($values) > 50) {
            throw new Exception("Le nom ne doit pas contenir plus de 50 caractères.");
        }
        $this->name = $values;
    }

    function setSubject($values)
    {
        $values = trim((string) $values);
        if ($values === '') {
            throw new Exception("La description est obligatoire.");
        } elseif (mb_strlen($values) > 2000) {
            throw new Exception("La description ne doit pas contenir plus de 2000 caractères.");
        }
        $this->subject = $values;
    }

    function setPhoto($file)
    {
        if (empty($file) || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new Exception("La photo est obligatoire.");
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erreur lors de l'envoi de la photo.");
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception("La photo ne doit pas dépasser 2 Mo.");
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!array_key_exists($mimeType, $allowedMimes)) {
            throw new Exception("Format accepté : JPG, PNG ou WEBP uniquement.");
        }

        $uploadDir = __DIR__ . '/../assets/img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid('project_', true) . '.' . $allowedMimes[$mimeType];

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
            throw new Exception("Impossible d'enregistrer la photo sur le serveur.");
        }

        $this->photo = $fileName;
    }

    function addParticipant($idStudent, $idRole, $explanation)
    {
        $sql = "SELECT `id_student` FROM `student` WHERE `id_student` = :id_student";
        $query = $this->db->prepare($sql);
        $query->execute([':id_student' => (string) $idStudent]);
        if (!$query->fetch()) {
            throw new Exception("Choisissez un étudiant pour chaque personne.");
        }

        $sql = "SELECT `id_projectrole` FROM `ProjectRole` WHERE `id_projectrole` = :id_role";
        $query = $this->db->prepare($sql);
        $query->execute([':id_role' => (string) $idRole]);
        if (!$query->fetch()) {
            throw new Exception("Choisissez un rôle pour chaque personne.");
        }

        $explanation = trim((string) $explanation);
        if ($explanation === '' || mb_strlen($explanation) > 100) {
            throw new Exception("Chaque description est obligatoire (100 caractères maximum).");
        }

        if (array_key_exists($idStudent, $this->participants)) {
            throw new Exception("Un étudiant ne peut être ajouté qu'une seule fois.");
        }

        $this->participants[$idStudent] = [
            'id_projectrole' => $idRole,
            'explanation'    => $explanation,
        ];
    }

    function hasParticipants(): bool
    {
        return !empty($this->participants);
    }

    function getAll()
    {
        $sql = "SELECT * FROM `Project` ORDER BY `ProjectName` ASC, `id_project` ASC";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute();
        return $QueryExecute->fetchAll();
    }

    function getParticipantsByProjectId(int $idProject)
    {
        $sql = "SELECT
                    `Participation`.`Explanation`,
                    `Participation`.`id_student`,
                    `Participation`.`id_projectrole`,
                    `student`.`Firstname`,
                    `student`.`Lastname`,
                    `student`.`picture`,
                    `ProjectRole`.`RoleName`
                FROM `Participation`
                JOIN `student` ON `Participation`.`id_student` = `student`.`id_student`
                JOIN `ProjectRole` ON `Participation`.`id_projectrole` = `ProjectRole`.`id_projectrole`
                WHERE `Participation`.`id_project` = :id_project";

        $query = $this->db->prepare($sql);
        $query->execute([':id_project' => $idProject]);
        return $query->fetchAll();
    }

    // La transaction évite d'avoir un projet enregistré sans ses participants
    function create(): int
    {
        $this->db->beginTransaction();

        try {
            $sql = "INSERT INTO `Project` (`ProjectName`, `ProjectPicture`, `subject`)
                    VALUES (:name, :picture, :subject)";
            $query = $this->db->prepare($sql);
            $query->execute([
                ':name'    => $this->name,
                ':picture' => $this->photo,
                ':subject' => $this->subject,
            ]);
            $idProject = (int) $this->db->lastInsertId();

            $sql = "INSERT INTO `Participation` (`Explanation`, `id_student`, `id_project`, `id_projectrole`)
                    VALUES (:explanation, :id_student, :id_project, :id_projectrole)";
            $query = $this->db->prepare($sql);
            foreach ($this->participants as $idStudent => $participant) {
                $query->execute([
                    ':explanation'    => $participant['explanation'],
                    ':id_student'     => $idStudent,
                    ':id_project'     => $idProject,
                    ':id_projectrole' => $participant['id_projectrole'],
                ]);
            }

            $this->db->commit();
            return $idProject;
        } catch (Exception $e) {
            $this->db->rollBack();
            // La photo ne sert plus si le projet n'est pas enregistré
            unlink(__DIR__ . '/../assets/img/' . $this->photo);
            throw $e;
        }
    }
}