<?php

namespace App\Models;

use Flight;

class LivraisonModel
{
    public function motos(): array
    {
        return Flight::db()->query('SELECT * FROM moto ORDER BY nom')->fetchAll();
    }

    public function livreurs(): array
    {
        return Flight::db()->query('SELECT * FROM livreur')->fetchAll();
    }

    public function trajets(): array
    {
        return Flight::db()->query(
            'SELECT t.id_trajet, d.nom AS depot, z.nom AS zone, t.distance_km
             FROM trajet t
             JOIN depot d ON d.id_depot = t.id_depot
             JOIN zone z  ON z.id_zone  = t.id_zone
             ORDER BY d.nom, z.nom'
        )->fetchAll();
    }

    /**
     * Contrôle puis enregistre une tournée.
     * Retourne la liste des erreurs (vide = tournée enregistrée).
     */
    public function ajouter(
        int $idLivreur, int $idMoto, int $idTrajet,
        int $recette, int $carburant,
        string $debut, string $fin
    ): array {
        $db = Flight::db();
        $db->beginTransaction();

        try {
            // Verrou sur le livreur et la moto : deux saisies simultanées passent l'une après l'autre
            $erreurs = [];
            if (!$this->existe('SELECT 1 FROM livreur WHERE id_livreur = ? FOR UPDATE', [$idLivreur])) {
                $erreurs[] = 'Livreur inconnu.';
            }
            if (!$this->existe('SELECT 1 FROM moto WHERE id_moto = ? FOR UPDATE', [$idMoto])) {
                $erreurs[] = 'Moto inconnue.';
            }
            if (!$this->existe('SELECT 1 FROM trajet WHERE id_trajet = ?', [$idTrajet])) {
                $erreurs[] = 'Trajet inconnu.';
            }

            // Chevauchement : ancienne.debut < nouvelle.fin ET ancienne.fin > nouvelle.debut
            if ($this->existe(
                'SELECT 1 FROM tournee WHERE id_livreur = ? AND date_debut < ? AND date_fin > ?',
                [$idLivreur, $fin, $debut]
            )) {
                $erreurs[] = 'Ce livreur est déjà en tournée sur ce créneau (pas de changement de moto en cours de tournée).';
            }
            if ($this->existe(
                'SELECT 1 FROM tournee WHERE id_moto = ? AND date_debut < ? AND date_fin > ?',
                [$idMoto, $fin, $debut]
            )) {
                $erreurs[] = 'Cette moto est déjà en tournée sur ce créneau.';
            }
            if ($this->existe(
                'SELECT 1 FROM panne WHERE id_moto = ? AND date_debut <= DATE(?)
                 AND (date_fin IS NULL OR date_fin >= DATE(?))',
                [$idMoto, $fin, $debut]
            )) {
                $erreurs[] = 'Cette moto est en panne à cette date.';
            }

            if ($erreurs) {
                $db->rollBack();
                return $erreurs;
            }

            // kilomètres = aller-retour, copiés depuis le trajet
            $db->prepare(
                'INSERT INTO tournee
                    (id_livreur, id_moto, id_trajet, kilometres, recette, carburant, date_debut, date_fin)
                 SELECT ?, ?, id_trajet, distance_km * 2, ?, ?, ?, ?
                 FROM trajet WHERE id_trajet = ?'
            )->execute([$idLivreur, $idMoto, $recette, $carburant, $debut, $fin, $idTrajet]);
            $db->commit();

            return [];
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    private function existe(string $sql, array $params): bool
    {
        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch() !== false;
    }

    public function findAll(): array
    {
        return Flight::db()->query(
            'SELECT t.id_tournee AS id, lv.nom_livreur, m.nom AS moto,
                    d.nom AS depot, z.nom AS zone, t.kilometres,
                    t.date_debut, t.date_fin, t.recette, t.carburant
             FROM tournee t
             JOIN livreur lv ON lv.id_livreur = t.id_livreur
             JOIN moto m     ON m.id_moto     = t.id_moto
             JOIN trajet tj  ON tj.id_trajet  = t.id_trajet
             JOIN depot d    ON d.id_depot    = tj.id_depot
             JOIN zone z     ON z.id_zone     = tj.id_zone
             ORDER BY t.date_debut DESC, t.id_tournee DESC'
        )->fetchAll();
    }

    public function totalParMoto(): array
    {
        return Flight::db()->query(
            'SELECT m.id_moto, m.nom,
                    SUM(t.recette)               AS totalRecette,
                    SUM(t.carburant)             AS totalCarburant,
                    SUM(t.recette - t.carburant) AS totalBenefice,
                    SUM(t.kilometres)            AS totalKilometres
             FROM tournee t
             JOIN moto m ON m.id_moto = t.id_moto
             GROUP BY m.id_moto, m.nom
             ORDER BY totalBenefice DESC'
        )->fetchAll();
    }
}
