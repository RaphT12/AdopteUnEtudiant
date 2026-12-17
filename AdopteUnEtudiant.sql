-- Généré par Cardina (MySQL)

-- issue de l'entité Contract
CREATE TABLE Contract (
  id_contract INT AUTO_INCREMENT PRIMARY KEY,
  ContractName VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- issue de l'entité Speciality
CREATE TABLE Speciality (
  id_speciality INT AUTO_INCREMENT PRIMARY KEY,
  SpecialityName VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- issue de l'entité Level
CREATE TABLE Level (
  id_level INT AUTO_INCREMENT PRIMARY KEY,
  LevelName VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- issue de l'entité WebsiteRole
CREATE TABLE WebsiteRole (
  id_websiterole INT AUTO_INCREMENT PRIMARY KEY,
  RoleName VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- issue de l'entité Project
CREATE TABLE Project (
  id_project INT AUTO_INCREMENT PRIMARY KEY,
  ProjectName VARCHAR(50) NOT NULL,
  ProjectPicture VARCHAR(50) NOT NULL,
  subject TEXT NOT NULL
) ENGINE=InnoDB;

-- issue de l'entité ProjectRole
CREATE TABLE ProjectRole (
  id_projectrole INT AUTO_INCREMENT PRIMARY KEY,
  RoleName VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- issue de l'entité account
CREATE TABLE account (
  id_account INT AUTO_INCREMENT PRIMARY KEY,
  Email VARCHAR(50) NOT NULL,
  Password VARCHAR(50) NOT NULL,
  id_websiterole INT NOT NULL,
  CONSTRAINT fk_account_id_websiterole FOREIGN KEY (id_websiterole) REFERENCES WebsiteRole (id_websiterole)
) ENGINE=InnoDB;

-- issue de l'entité student
CREATE TABLE student (
  id_student INT AUTO_INCREMENT PRIMARY KEY,
  Firstname VARCHAR(50) NOT NULL,
  Lastname VARCHAR(50) NOT NULL,
  Birthday DATE NOT NULL,
  Phone VARCHAR(50) NOT NULL,
  City VARCHAR(50) NOT NULL,
  Linkedin VARCHAR(50),
  Github VARCHAR(50),
  Portfolio VARCHAR(50),
  Biography VARCHAR(50),
  picture VARCHAR(100),
  id_contract INT,
  id_level INT NOT NULL,
  id_speciality INT NOT NULL,
  id_account INT NOT NULL,
  CONSTRAINT fk_student_id_contract FOREIGN KEY (id_contract) REFERENCES Contract (id_contract),
  CONSTRAINT fk_student_id_level FOREIGN KEY (id_level) REFERENCES Level (id_level),
  CONSTRAINT fk_student_id_speciality FOREIGN KEY (id_speciality) REFERENCES Speciality (id_speciality),
  CONSTRAINT fk_student_id_account FOREIGN KEY (id_account) REFERENCES account (id_account),
  CONSTRAINT uq_student_id_account UNIQUE (id_account)
) ENGINE=InnoDB;

-- issue de l'entité Participation
CREATE TABLE Participation (
  id_participation INT AUTO_INCREMENT PRIMARY KEY,
  Explanation VARCHAR(100) NOT NULL,
  id_student INT NOT NULL,
  id_project INT NOT NULL,
  id_projectrole INT NOT NULL,
  CONSTRAINT fk_Participation_id_student FOREIGN KEY (id_student) REFERENCES student (id_student),
  CONSTRAINT fk_Participation_id_project FOREIGN KEY (id_project) REFERENCES Project (id_project),
  CONSTRAINT fk_Participation_id_projectrole FOREIGN KEY (id_projectrole) REFERENCES ProjectRole (id_projectrole)
) ENGINE=InnoDB;

-- issue de l'entité skills
CREATE TABLE skills (
  id_skills INT AUTO_INCREMENT PRIMARY KEY,
  NameSkills VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- table issue de l'association avoir (x,n)–(x,n)
CREATE TABLE avoir (
  id_skills INT NOT NULL,
  id_student INT NOT NULL,
  PRIMARY KEY (id_skills, id_student),
  CONSTRAINT fk_avoir_id_skills FOREIGN KEY (id_skills) REFERENCES skills (id_skills),
  CONSTRAINT fk_avoir_id_student FOREIGN KEY (id_student) REFERENCES student (id_student)
) ENGINE=InnoDB;
