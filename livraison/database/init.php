<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

// ---------- 1) SUPPRESSION ----------
$pdo->exec('DROP VIEW  IF EXISTS v_totalComplet');
$pdo->exec('DROP TABLE IF EXISTS livraison');
$pdo->exec('DROP TABLE IF EXISTS moto');
$pdo->exec('DROP TABLE IF EXISTS livreur');

// ---------- 2) TABLES ----------
$pdo->exec('CREATE TABLE livreur (
    id_livreur  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_livreur TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE moto (
    id_moto    INTEGER PRIMARY KEY AUTOINCREMENT,
    nom        TEXT NOT NULL,
    disponible INTEGER NOT NULL DEFAULT 1      -- 1 = disponible, 0 = non
)');

// livraison RÉFÉRENCE livreur et moto (clés étrangères) :
// on ne peut pas y mettre un id_livreur / id_moto qui n'existe pas.
$pdo->exec('CREATE TABLE livraison (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    id_livreur INTEGER NOT NULL,
    id_moto    INTEGER NOT NULL,
    lieu       TEXT    NOT NULL,
    kilometres INTEGER NOT NULL,               -- sans accent : plus sûr en SQL/PHP
    date_debut TEXT    NOT NULL,               -- format AAAA-MM-JJ
    date_fin   TEXT    NOT NULL,
    recette    INTEGER NOT NULL,
    carburant  INTEGER NOT NULL,
    FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    FOREIGN KEY (id_moto)    REFERENCES moto(id_moto)
)');

// ---------- 3) DONNÉES DE TEST ----------
$st = $pdo->prepare('INSERT INTO livreur (nom_livreur) VALUES (?)');
foreach (['Rakoto', 'Rabe', 'Randria', 'Razafy', 'Rasoa', 'Andry'] as $nom) {
    $st->execute([$nom]);
}

$st = $pdo->prepare('INSERT INTO moto (nom, disponible) VALUES (?, ?)');
foreach ([
    ['Yamaha Sirius', 1], ['Honda Wave', 1], ['Honda Dream', 0],
    ['Suzuki Smash', 1],  ['TVS Apache', 0], ['Bajaj Boxer', 1],
] as $m) {
    $st->execute($m);
}

// id_livreur, id_moto, lieu, kilometres, date_debut, date_fin, recette, carburant
$st = $pdo->prepare('INSERT INTO livraison
    (id_livreur, id_moto, lieu, kilometres, date_debut, date_fin, recette, carburant)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
foreach ([
    [1, 1, 'Analakely', 12, '2026-12-08', '2026-12-08', 25000, 4000],
    [2, 2, 'Ivandry',   18, '2026-12-08', '2026-12-08', 32000, 6000],
    [1, 1, 'Ivandry',   18, '2026-12-09', '2026-12-09', 30000, 5500],
    [3, 4, 'Analakely', 12, '2026-12-09', '2026-12-09', 22000, 3500],
    [2, 2, 'Analakely', 12, '2026-12-10', '2026-12-10', 27000, 4200],
] as $l) {
    $st->execute($l);
}

// ---------- 4) VUE SQL : totaux par moto ----------
// Utilisée par LivraisonModel::totalParMoto(). Une vue = une requête enregistrée.
$pdo->exec('CREATE VIEW v_totalComplet AS
    SELECT m.id_moto AS id_moto,
           m.nom AS nom,
           SUM(l.recette)                  AS totalRecette,
           SUM(l.carburant)                AS totalCarburant,
           SUM(l.recette - l.carburant)    AS totalBenefice,
           SUM(l.kilometres)               AS totalKilometres
    FROM livraison l
    JOIN moto m ON m.id_moto = l.id_moto
    GROUP BY m.id_moto, m.nom
    ORDER BY totalBenefice DESC');

echo "Base initialisée\n";
