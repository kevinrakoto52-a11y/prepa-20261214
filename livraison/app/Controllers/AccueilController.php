<?php

namespace App\Controllers;

use Flight;
use PDOException;
use App\Models\ConnexionModel;

class AccueilController
{
    public function index(): void
    {
        $etat = null;
        $erreur = null;

        try {
            $etat = (new ConnexionModel())->etat();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur = $e->getMessage();
        }

        Flight::render('accueil', ['etat' => $etat, 'erreur' => $erreur]);
    }
}
