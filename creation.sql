DROP DATABASE IF EXISTS Musicode;
CREATE DATABASE Musicode;

USE Musicode;

CREATE TABLE Utilisateur (
    Id_User INT AUTO_INCREMENT,
    Nom_User VARCHAR(50) NOT NULL,
    Prenom_User VARCHAR(50) NOT NULL,
    Mail_User VARCHAR(50) NOT NULL UNIQUE,
    MDP_User VARCHAR(255) NOT NULL,
    PRIMARY KEY(Id_User)
);

CREATE TABLE Collection (
    Id_Col INT AUTO_INCREMENT,
    PRIMARY KEY(Id_Col)
);

CREATE TABLE Musique (
    Id_Mus INT AUTO_INCREMENT,
    Nom_Mus VARCHAR(50) NOT NULL,
    Auteur_Mus VARCHAR(50) NOT NULL,
    Duree_Mus INT NOT NULL,
    Album_Mus VARCHAR(50),
    PRIMARY KEY(Id_Mus)
);

CREATE TABLE Contenu (
    Id_Col INT NOT NULL,
    Id_Mus INT NOT NULL,
    PRIMARY KEY(Id_Col, Id_Mus),
    FOREIGN KEY(Id_Col) REFERENCES Collection(Id_Col),
    FOREIGN KEY(Id_Mus) REFERENCES Musique(Id_Mus)
);

CREATE TABLE Note (
    Id_User INT NOT NULL,
    Id_Mus INT NOT NULL,
    Note_Mus DECIMAL(1,1),
    PRIMARY KEY(Id_User, Id_Mus),
    FOREIGN KEY(Id_User) REFERENCES Utilisateur(Id_User),
    FOREIGN KEY(Id_Mus) REFERENCES Musique(Id_Mus)
);

CREATE TABLE config (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting VARCHAR(100) NOT NULL UNIQUE,
    value VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO config (setting, value) VALUES
    ('site_key', ''),
    ('site_timezone', 'Europe/Paris'),
    ('table_users', 'auth_users'),
    ('table_sessions', 'auth_sessions'),
    ('table_attempts', 'auth_attempts'),
    ('table_requests', 'auth_requests'),
    ('cookie_remember', '+1 month'),
    ('bcrypt_cost', '10'),
    ('verify_email_min_length', '5'),
    ('verify_email_max_length', '50'),
    ('verify_email_use_banlist', '0'),
    ('verify_password_min_length', '1'),
    ('verify_password_max_length', '150'),
    ('verify_password_strong_requirements', '0'),
    ('attack_mitigation_time', '+30 minutes'),
    ('attempts_before_verify', '5'),
    ('attempts_before_ban', '30');

CREATE TABLE auth_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(39) NOT NULL,
    expiredate DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE auth_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uid INT NOT NULL,
    rkey VARCHAR(20) NOT NULL,
    expire DATETIME NOT NULL,
    type VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE auth_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uid INT NOT NULL,
    hash VARCHAR(40) NOT NULL,
    expiredate DATETIME NOT NULL,
    ip VARCHAR(39) NOT NULL,
    agent VARCHAR(255) NOT NULL,
    cookie_crc VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE VIEW auth_users AS
SELECT
    Id_User AS id,
    Mail_User AS email,
    MDP_User AS password,
    1 AS isactive
FROM Utilisateur;