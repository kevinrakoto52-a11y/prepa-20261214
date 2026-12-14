<?php

namespace App\Models;

use Flight;

class LivraisonModel
{
    public function motosDisponibles(): array
    {
        return Flight::db()->query('SELECT * FROM moto WHERE disponible = 1')->fetchAll();
    }

    public function livreurs(): array
    {
        return Flight::db()->query('SELECT * FROM livreur')->fetchAll();
    }

    public function ajouter(
        int $idLivreur,
        int $idMoto,
        string $lieu,
        int $kilometres,
        int $recette,
        int $carburant,
        string $dateDebut,
        string $dateFin
    ): void {
        $stmt = Flight::db()->prepare(
            'INSERT INTO livraison
                (id_livreur, id_moto, lieu, kilometres, recette, carburant, date_debut, date_fin)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$idLivreur, $idMoto, $lieu, $kilometres, $recette, $carburant, $dateDebut, $dateFin]);
    }

    public function findAll(): array
    {
        return Flight::db()->query(
            'SELECT l.id, lv.nom_livreur, m.nom AS moto, l.lieu, l.kilometres,
                    l.date_debut, l.date_fin, l.recette, l.carburant
             FROM livraison l
             JOIN livreur lv ON lv.id_livreur = l.id_livreur
             JOIN moto m     ON m.id_moto     = l.id_moto
             ORDER BY l.date_debut DESC, l.id DESC'
        )->fetchAll();
    }

    public function totalParMoto(): array
    {
        return Flight::db()->query('SELECT * FROM v_totalComplet')->fetchAll();
    }
}
