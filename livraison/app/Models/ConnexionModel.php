<?php

namespace App\Models;

use Flight;

class ConnexionModel
{
    private const TABLES = [
        'livreur', 'moto', 'depot', 'zone', 'trajet', 'tournee',
        'panne', 'versement_minimum', 'parametre_salaire',
    ];

    public function etat(): array
    {
        $db = Flight::db();
        $lignes = [];

        // Noms fixes (constante ci-dessus) : aucune saisie utilisateur dans la requête
        foreach (self::TABLES as $table) {
            $lignes[$table] = (int) $db->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
        }

        return [
            'base'    => $db->query('SELECT DATABASE()')->fetchColumn(),
            'version' => $db->query('SELECT VERSION()')->fetchColumn(),
            'tables'  => $lignes,
        ];
    }
}
