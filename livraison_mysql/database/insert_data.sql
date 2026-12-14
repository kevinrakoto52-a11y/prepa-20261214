-- Données de test. À importer après create_tables.sql :
-- mysql -u root -p < database/insert_data.sql
SET NAMES utf8mb4;
USE livraison_moto;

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

-- Novembre : plusieurs tournées par jour
INSERT INTO tournee (id_livreur,id_moto,id_trajet,date_debut,date_fin,kilometres,recette,carburant) VALUES
(2,2,1,'2026-11-16 08:30','2026-11-16 09:35',12,28000,4000),
(1,1,3,'2026-11-16 10:00','2026-11-16 10:40', 6,17000,2500),
(4,6,4,'2026-11-17 08:00','2026-11-17 09:10',11,21000,3500),
(3,4,3,'2026-11-17 11:30','2026-11-17 12:10', 6,12000,2000),
(1,2,5,'2026-11-30 08:00','2026-11-30 09:30',14,31000,5000),
(2,1,2,'2026-11-30 08:00','2026-11-30 09:00',10,19000,3000);
