<?php

namespace App\Controllers;

use Flight;
use App\Models\LivraisonModel;

class LivraisonController
{
    // Appelé par : GET /    -> affiche le formulaire
    public function showForm(): void
    {
        $model = new LivraisonModel();

        Flight::render('dataForm', [
            'motos'    => $model->motosDisponibles(),
            'livreurs' => $model->livreurs(),
        ]);
    }

    public function save(): void
    {
        $d = Flight::request()->data;

        (new LivraisonModel())->ajouter(
            (int) $d->id_livreur,
            (int) $d->id_moto,
            (string) $d->lieu,
            (int) $d->kilometre,
            (int) $d->recette,
            (int) $d->carburant,
            (string) $d->dateDebut,
            (string) $d->dateFin
        );

        Flight::redirect('/liste');
    }

    public function liste(): void
    {
        Flight::render('liste', ['livraisons' => (new LivraisonModel())->findAll()]);
    }

    public function total(): void
    {
        Flight::render('total', ['total' => (new LivraisonModel())->totalParMoto()]);
    }
}
