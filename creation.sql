DROP DATABASE IF EXISTS Musicode;
CREATE DATABASE Musicode;

USE Musicode;

CREATE TABLE Utilisateur (
    Id_User INT AUTO_INCREMENT,
    Nom_User VARCHAR(50) NOT NULL,
    Prenom_User VARCHAR(50) NOT NULL,
    Mail_User VARCHAR(50) NOT NULL UNIQUE,
    MDP_User VARCHAR(50) NOT NULL,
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
    Note_Mus INT NOT NULL,
    PRIMARY KEY(Id_User, Id_Mus),
    FOREIGN KEY(Id_User) REFERENCES Utilisateur(Id_User),
    FOREIGN KEY(Id_Mus) REFERENCES Musique(Id_Mus)
);
    
    