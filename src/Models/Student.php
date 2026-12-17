<?php

namespace Models;

use Exception;
use PDO;

class Student extends Database
{
    
    private $id_student;
    private $firstname;
    private $lastname;
    private $birthday;
    private $email;
    private $phone;
    private $city;
    private $linkedin;
    private $github;
    private $portfolio;
    private $biography;
    private $photo;
    private $id_contrat;
    private $id_niveau;
    private $id_speciality;
    private $id_account;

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

    function setEmail($values)
    {
        $values = trim((string) $values);
        if ($values === '') {
            throw new Exception("L'adresse e-mail est obligatoire.");
        } elseif (!filter_var($values, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'adresse e-mail n'est pas valide.");
        } elseif (mb_strlen($values) > 100) {
            throw new Exception("L'adresse e-mail ne doit pas contenir plus de 100 caractères.");
        }
        $this->email = $values;
    }

    function setFirstname($values)
    {
        if($values == ''){
            throw new Exception("Le prénom est obligatoir.");
        }elseif(mb_strlen($values) > 50){
            throw new Exception("Le prénom doit contenir moins de 50 caractères");
        }else{
            $this->firstname = $values;
        }
    }

    function setLastname($values)
    {
        if($values == ''){
            throw new Exception("Le nom est obligatoir.");
        }elseif(mb_strlen($values) > 50){
            throw new Exception("Le nom doit contenir moins de 50 caractères");
        }else{
            $this->lastname = $values;
        }
    }

    function setBirthday($values)
    {
        $dateajd = date("Y-m-d");
        if(empty($values)){
            throw new Exception("La date est obligatoir");
        }else if($values >= $dateajd){
            throw new Exception("La date doit être supérieur à la date d'aujourd'hui");
        }else{
            $this->birthday = $values;
        }
    }

    function setPhone($values)
    {
        if(empty($values)){
            throw new Exception("Le numero de téléphone est obligatoire.");
        }else{
            $this->phone = $values;
        }
        
    }

    function setCity($values)
    {
        if(empty($values)){
            throw new Exception("La ville est obligatoire");
        }elseif(mb_strlen($values) > 50){
            throw new Exception("La ville ne doit pas contenir plus de 50 caracteres");
        }else{
            $this->city = $values;
        }
    }

    function setBiography($values)
    {
        $values = trim((string) $values);
        if ($values === '') {
            throw new Exception("La biographie est obligatoire.");
        } elseif (mb_strlen($values) > 500) {
            throw new Exception("La biographie ne doit pas contenir plus de 500 caractères.");
        }
        $this->biography = $values;
    }

    function setAccountId($idAccount)
    {
        if (empty($idAccount)) {
            throw new Exception("Compte invalide.");
        }
        $this->id_account = $idAccount;
    }

    function setPhoto($file)
    {
        if (empty($file) || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new Exception("La photo est obligatoire.");
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erreur lors de l'envoi de la photo.");
        }

        $maxSize = 2 * 1024 * 1024; // 2 Mo
        if ($file['size'] > $maxSize) {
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

        // Depuis src/Models/Student.php -> ../assets/img/
        $uploadDir = __DIR__ . '/../assets/img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid('student_', true) . '.' . $allowedMimes[$mimeType];
        $destination = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception("Impossible d'enregistrer la photo sur le serveur.");
        }

        $this->photo = $fileName;
    }



    function setLinkedin($values)
    {
        $values = trim((string) $values);
        if ($values !== '' && !filter_var($values, FILTER_VALIDATE_URL)) {
            throw new Exception("L'URL LinkedIn n'est pas valide.");
        }
        $this->linkedin = $values !== '' ? $values : null;
    }

    function setGithub($values)
    {
        $values = trim((string) $values);
        if ($values !== '' && !filter_var($values, FILTER_VALIDATE_URL)) {
            throw new Exception("L'URL GitHub n'est pas valide.");
        }
        $this->github = $values !== '' ? $values : null;
    }

    function setPortfolio($values)
    {
        $values = trim((string) $values);
        if ($values !== '' && !filter_var($values, FILTER_VALIDATE_URL)) {
            throw new Exception("L'URL du portfolio n'est pas valide.");
        }
        $this->portfolio = $values !== '' ? $values : null;
    }

    function setIdContrat($values)
    {
        if (empty($values)) {
            throw new Exception("Contrat invalide");
        }

        $sql = "SELECT `id_contract` FROM `Contract` WHERE `id_contract` = :id_contract";
        $query = $this->db->prepare($sql);
        $query->execute([':id_contract' => $values]);

        if (!$query->fetch()) {
            throw new Exception("Contrat invalide");
        }

        $this->id_contrat = $values;
    }

    function setIdNiveau($values)
    {
        if (empty($values)) {
            throw new Exception("Niveau invalide");
        }

        $sql = "SELECT `id_level` FROM `Level` WHERE `id_level` = :id_level";
        $query = $this->db->prepare($sql);
        $query->execute([':id_level' => $values]);

        if (!$query->fetch()) {
            throw new Exception("Niveau invalide");
        }

        $this->id_niveau = $values;
    }

    function setIdSpeciality($values)
    {
        if (empty($values)) {
            throw new Exception("Spécialité invalide");
        }

        $sql = "SELECT `id_speciality` FROM `Speciality` WHERE `id_speciality` = :id_speciality";
        $query = $this->db->prepare($sql);
        $query->execute([':id_speciality' => $values]);

        if (!$query->fetch()) {
            throw new Exception("Spécialité invalide");
        }

        $this->id_speciality = $values;
    }


    function setidAccount($values)
    {
        if (empty($values)) {
            throw new Exception("Id invalide");
        }
        $sql = "SELECT `id_account` FROM `student` WHERE `id_account` = :id_account";
        $query = $this->db->prepare($sql);
        $query->execute([':id_account' => $values]);

        if (!$query->fetch()) {
            throw new Exception("Id invalide");
        }

        $this->id_account = $values;
    }

	function getAll(){
		$sql = "SELECT * FROM `student` 
                JOIN `Speciality` ON `student`.`id_speciality` = `Speciality`.`id_speciality`
                JOIN `Contract` ON `student`.`id_contract` = `Contract`.`id_contract`
                JOIN `Level` ON `student`.`id_level` = `Level`.`id_level`";
		$QueryExecute = $this->db->prepare($sql);
		$QueryExecute->execute();
		return $QueryExecute->fetchAll();
	}

    function getByIdAccount(){
        $sql = "SELECT * FROM `student` 
                WHERE `id_account` = :id_account";
		$QueryExecute = $this->db->prepare($sql);
		$QueryExecute->execute(['id_account' => $this->id_account]);
		return $QueryExecute->fetch();
	}

    function getByStudent(){
        $sql = "SELECT * FROM `student` 
                LEFT JOIN `Speciality` ON `student`.`id_speciality` = `Speciality`.`id_speciality`
                LEFT JOIN `Contract` ON `student`.`id_contract` = `Contract`.`id_contract`
                LEFT JOIN `Level` ON `student`.`id_level` = `Level`.`id_level`
                WHERE `student`.`id_student` = :id_student";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute(['id_student' => $this->id_student]);
        return $QueryExecute->fetch();
    }

    function getWithFiltre()
    {
        $sql = "SELECT * FROM `student`
                JOIN `Speciality` ON `student`.`id_speciality` = `Speciality`.`id_speciality`
                JOIN `Contract` ON `student`.`id_contract` = `Contract`.`id_contract`
                JOIN `Level` ON `student`.`id_level` = `Level`.`id_level`
                WHERE 1=1";
        $param = [];

        if (!empty($this->id_contrat)) {
            $sql .= " AND `student`.`id_contract` = :id_contract";
            $param['id_contract'] = $this->id_contrat;
        }

        if (!empty($this->id_niveau)) {
            $sql .= " AND `student`.`id_level` = :id_niveau";
            $param['id_niveau'] = $this->id_niveau;
        }

        if (!empty($this->id_speciality)) {
            $sql .= " AND `student`.`id_speciality` = :id_speciality";
            $param['id_speciality'] = $this->id_speciality;
        }

        $queryExecute = $this->db->prepare($sql);
        $queryExecute->execute($param);
        return $queryExecute->fetchAll();
    }

    function create(): int
    {
        $sql = "INSERT INTO `student` (
            `Firstname`, `Lastname`, `Birthday`, `Phone`, `City`,
            `Linkedin`, `Github`, `Portfolio`, `Biography`, `picture`,
            `id_contract`, `id_level`, `id_speciality`, `id_account`
        ) VALUES (
            :firstname, :lastname, :birthday, :phone, :city,
            :linkedin, :github, :portfolio, :biography, :picture,
            :id_contract, :id_level, :id_speciality, :id_account
        )";

        $query = $this->db->prepare($sql);
        $query->execute([
            ':firstname'     => $this->firstname,
            ':lastname'      => $this->lastname,
            ':birthday'      => $this->birthday,
            ':phone'         => $this->phone,
            ':city'          => $this->city,
            ':linkedin'      => $this->linkedin,
            ':github'        => $this->github,
            ':portfolio'     => $this->portfolio,
            ':biography'     => $this->biography,
            ':picture'       => $this->photo,
            ':id_contract'   => $this->id_contrat,
            ':id_level'      => $this->id_niveau,
            ':id_speciality' => $this->id_speciality,
            ':id_account'    => $this->id_account,
        ]);

        return (int) $this->db->lastInsertId();
    }


    function setExistingPhoto($picture)
    {
        $this->photo = $picture;
    }

    function updateByAccountId(int $idAccount)
    {
        $sql = "UPDATE `student` SET
            `Firstname` = :firstname,
            `Lastname` = :lastname,
            `Birthday` = :birthday,
            `Phone` = :phone,
            `City` = :city,
            `Linkedin` = :linkedin,
            `Github` = :github,
            `Portfolio` = :portfolio,
            `Biography` = :biography,
            `picture` = :picture,
            `id_contract` = :id_contract,
            `id_level` = :id_level,
            `id_speciality` = :id_speciality
        WHERE `id_account` = :id_account";

        $query = $this->db->prepare($sql);
        return $query->execute([
            ':firstname'     => $this->firstname,
            ':lastname'      => $this->lastname,
            ':birthday'      => $this->birthday,
            ':phone'         => $this->phone,
            ':city'          => $this->city,
            ':linkedin'      => $this->linkedin,
            ':github'        => $this->github,
            ':portfolio'     => $this->portfolio,
            ':biography'     => $this->biography,
            ':picture'       => $this->photo,
            ':id_contract'   => $this->id_contrat,
            ':id_level'      => $this->id_niveau,
            ':id_speciality' => $this->id_speciality,
            ':id_account'    => $idAccount,
        ]);
    }

    function getAccountIdByStudentId(int $idStudent)
    {
        $sql = "SELECT `id_account` FROM `student` WHERE `id_student` = :id_student";
        $query = $this->db->prepare($sql);
        $query->execute([':id_student' => $idStudent]);
        $row = $query->fetch();
        return $row ? (int) $row['id_account'] : null;
    }

    function updateById(int $idStudent)
    {
        $sql = "UPDATE `student` SET
            `Firstname` = :firstname,
            `Lastname` = :lastname,
            `Birthday` = :birthday,
            `Phone` = :phone,
            `City` = :city,
            `Linkedin` = :linkedin,
            `Github` = :github,
            `Portfolio` = :portfolio,
            `Biography` = :biography,
            `picture` = :picture,
            `id_contract` = :id_contract,
            `id_level` = :id_level,
            `id_speciality` = :id_speciality
        WHERE `id_student` = :id_student";

        $query = $this->db->prepare($sql);
        return $query->execute([
            ':firstname'     => $this->firstname,
            ':lastname'      => $this->lastname,
            ':birthday'      => $this->birthday,
            ':phone'         => $this->phone,
            ':city'          => $this->city,
            ':linkedin'      => $this->linkedin,
            ':github'        => $this->github,
            ':portfolio'     => $this->portfolio,
            ':biography'     => $this->biography,
            ':picture'       => $this->photo,
            ':id_contract'   => $this->id_contrat,
            ':id_level'      => $this->id_niveau,
            ':id_speciality' => $this->id_speciality,
            ':id_student'    => $idStudent,
        ]);
    }

    function getProjectBystudent()
    {
        $sql = "SELECT 
                    s.id_student,
                    s.Firstname,
                    s.Lastname,
                    p.id_project,
                    p.ProjectName,
                    p.subject,
                    p.ProjectPicture,
                    pa.Explanation AS RoleExplanation,
                    pr.RoleName
                FROM `student` s
                INNER JOIN `Participation` pa ON s.id_student = pa.id_student
                INNER JOIN `Project` p ON pa.id_project = p.id_project
                LEFT JOIN `ProjectRole` pr ON pa.id_projectrole = pr.id_projectrole
                WHERE s.id_student = :id_student
                ORDER BY p.id_project DESC";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute(['id_student' => $this->id_student]);
        return $QueryExecute->fetchAll();
    }
}
