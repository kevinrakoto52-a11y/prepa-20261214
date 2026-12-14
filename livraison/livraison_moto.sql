-- Base : livraison_moto (MySQL 8 / MariaDB)
-- ATTENTION : ce script supprime et recrée la base.
-- Import : mysql -u root -p < database/livraison_moto.sql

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

-- ---------- DONNÉES DE TEST ----------
INSERT INTO livreur (id_livreur, nom_livreur) VALUES
(1,'Rakoto'),(2,'Rabe'),(3,'Randria'),(4,'Razafy'),(5,'Rasoa'),(6,'Andry');

INSERT INTO moto (id_moto, nom, immatriculation) VALUES
(1,'Yamaha Sirius','1234 TAA'),(2,'Honda Wave','2345 TAB'),(3,'Honda Dream','3456 TAC'),
(4,'Suzuki Smash','4567 TAD'),(5,'TVS Apache','5678 TAE'),(6,'Bajaj Boxer','6789 TAF');

INSERT INTO depot (id_depot, nom) VALUES (1,'Dépôt Andraharo'),(2,'Dépôt Anosizato');

INSERT INTO zone (id_zone, nom) VALUES (1,'Analakely'),(2,'Ivandry'),(3,'Ankorondrano'),(4,'Itaosy');

INSERT INTO trajet (id_trajet, id_depot, id_zone, distance_km) VALUES
(1,1,1,6.0),(2,1,2,5.0),(3,1,3,3.0),(4,2,1,5.5),(5,2,4,7.0);

INSERT INTO tournee (id_livreur,id_moto,id_trajet,date_debut,date_fin,kilometres,recette,carburant) VALUES
(1,1,1,'2026-12-08 08:00','2026-12-08 09:10',12,25000,4000),
(1,1,2,'2026-12-08 10:00','2026-12-08 10:55',10,18000,3000),
(2,2,2,'2026-12-08 11:30','2026-12-08 12:30',10,32000,3500),
(1,2,3,'2026-12-09 08:00','2026-12-09 08:40', 6,15000,2000),
(3,4,4,'2026-12-09 09:00','2026-12-09 10:15',11,22000,3500),
(2,1,5,'2026-12-09 14:00','2026-12-09 15:30',14,30000,5500),
(2,2,1,'2026-12-10 08:00','2026-12-10 09:05',12,27000,4200),
(4,6,3,'2026-12-10 09:00','2026-12-10 09:35', 6, 9000,2000),
(1,1,1,'2026-11-16 08:00','2026-11-16 09:10',12,24000,4000),
(3,4,2,'2026-11-17 10:00','2026-11-17 11:00',10,20000,3200);

INSERT INTO panne (id_moto, date_debut, date_fin, motif) VALUES
(3,'2026-11-20','2026-11-27','Embrayage'),
(5,'2026-11-25','2026-12-03','Moteur'),
(3,'2026-12-07',NULL,'Chaîne cassée'),
(5,'2026-12-09',NULL,'Pneu et frein');

INSERT INTO versement_minimum (id_moto, date_effet, montant) VALUES
(1,'2026-01-01',40000),(2,'2026-01-01',30000),(3,'2026-01-01',30000),
(4,'2026-01-01',25000),(5,'2026-01-01',35000),(6,'2026-01-01',30000);

INSERT INTO parametre_salaire (date_effet, taux_atteint, taux_inferieur) VALUES
('2026-01-01',25.00,8.00);
