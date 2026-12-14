-- Base : livraison_moto (MySQL 8 / MariaDB)
-- ATTENTION : ce script supprime et recrée la base.
-- Import : mysql -u root -p < database/create_tables.sql

SET NAMES utf8mb4;
DROP DATABASE IF EXISTS livraison_moto;
CREATE DATABASE livraison_moto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livraison_moto;

CREATE TABLE livreur (
    id_livreur  INT AUTO_INCREMENT PRIMARY KEY,
    nom_livreur VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE moto (
    id_moto         INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    immatriculation VARCHAR(20)  NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE depot (
    id_depot INT AUTO_INCREMENT PRIMARY KEY,
    nom      VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE zone (
    id_zone INT AUTO_INCREMENT PRIMARY KEY,
    nom     VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Distance connue à l'avance (aller simple) entre un dépôt et une zone
CREATE TABLE trajet (
    id_trajet   INT AUTO_INCREMENT PRIMARY KEY,
    id_depot    INT NOT NULL,
    id_zone     INT NOT NULL,
    distance_km DECIMAL(5,1) NOT NULL CHECK (distance_km > 0),
    UNIQUE (id_depot, id_zone),
    FOREIGN KEY (id_depot) REFERENCES depot(id_depot),
    FOREIGN KEY (id_zone)  REFERENCES zone(id_zone)
) ENGINE=InnoDB;

-- Une seule moto et un seul livreur par tournée. Montants en Ariary.
CREATE TABLE tournee (
    id_tournee INT AUTO_INCREMENT PRIMARY KEY,
    id_livreur INT NOT NULL,
    id_moto    INT NOT NULL,
    id_trajet  INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin   DATETIME NOT NULL,
    kilometres DECIMAL(6,1) NOT NULL,   -- aller-retour, figé à la saisie
    recette    INT NOT NULL CHECK (recette >= 0),
    carburant  INT NOT NULL CHECK (carburant >= 0),
    CHECK (date_fin > date_debut),
    FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    FOREIGN KEY (id_moto)    REFERENCES moto(id_moto),
    FOREIGN KEY (id_trajet)  REFERENCES trajet(id_trajet)
) ENGINE=InnoDB;

-- date_fin NULL = panne toujours en cours
CREATE TABLE panne (
    id_panne   INT AUTO_INCREMENT PRIMARY KEY,
    id_moto    INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin   DATE NULL,
    motif      VARCHAR(150),
    CHECK (date_fin IS NULL OR date_fin >= date_debut),
    FOREIGN KEY (id_moto) REFERENCES moto(id_moto)
) ENGINE=InnoDB;

-- Historisés par date d'effet : modifier une valeur = ajouter une ligne,
-- les anciens salaires restent donc calculés avec les anciennes valeurs.
CREATE TABLE versement_minimum (
    id_versement_minimum INT AUTO_INCREMENT PRIMARY KEY,
    id_moto    INT NOT NULL,
    date_effet DATE NOT NULL,
    montant    INT NOT NULL CHECK (montant >= 0),
    UNIQUE (id_moto, date_effet),
    FOREIGN KEY (id_moto) REFERENCES moto(id_moto)
) ENGINE=InnoDB;

CREATE TABLE parametre_salaire (
    id_parametre   INT AUTO_INCREMENT PRIMARY KEY,
    date_effet     DATE NOT NULL UNIQUE,
    taux_atteint   DECIMAL(5,2) NOT NULL,  -- % si versement >= minimum
    taux_inferieur DECIMAL(5,2) NOT NULL   -- % sinon
) ENGINE=InnoDB;

