<?php

namespace App\Controllers;

use DateTime;
use Flight;
use App\Models\LivraisonModel;

class LivraisonController
{
    private const CHAMPS = ['id_livreur', 'id_moto', 'id_trajet', 'dateDebut', 'dateFin', 'recette', 'carburant'];

    public function showForm(): void
    {
        $this->afficher();
    }

    public function save(): void
    {
        $saisie = [];
        foreach (self::CHAMPS as $champ) {
            $valeur = Flight::request()->data[$champ] ?? '';
            $saisie[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        $erreurs = [];
        $debut = $this->lireDate($saisie['dateDebut']);
        $fin   = $this->lireDate($saisie['dateFin']);

        if ($debut === null) {
            $erreurs[] = 'Date et heure de début invalides.';
        }
        if ($fin === null) {
            $erreurs[] = 'Date et heure de fin invalides.';
        }
        if ($debut !== null && $fin !== null && $fin <= $debut) {
            $erreurs[] = 'La fin doit être postérieure au début.';
        }

        $options = ['options' => ['min_range' => 0, 'max_range' => 100000000]];
        $recette   = filter_var($saisie['recette'], FILTER_VALIDATE_INT, $options);
        $carburant = filter_var($saisie['carburant'], FILTER_VALIDATE_INT, $options);

        if ($recette === false) {
            $erreurs[] = 'La recette doit être un nombre entier positif.';
        }
        if ($carburant === false) {
            $erreurs[] = 'Le carburant doit être un nombre entier positif.';
        }

        if (!$erreurs) {
            $erreurs = (new LivraisonModel())->ajouter(
                (int) $saisie['id_livreur'],
                (int) $saisie['id_moto'],
                (int) $saisie['id_trajet'],
                $recette,
                $carburant,
                $debut->format('Y-m-d H:i:s'),
                $fin->format('Y-m-d H:i:s')
            );
        }

        if ($erreurs) {
            $this->afficher($erreurs, $saisie);
            return;
        }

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

    private function afficher(array $erreurs = [], array $saisie = []): void
    {
        $model = new LivraisonModel();

        Flight::render('dataForm', [
            'motos'    => $model->motos(),
            'livreurs' => $model->livreurs(),
            'trajets'  => $model->trajets(),
            'erreurs'  => $erreurs,
            'saisie'   => $saisie,
        ]);
    }

    // Accepte uniquement le format envoyé par <input type="datetime-local">
    private function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $texte);

        return $date && $date->format('Y-m-d\TH:i') === $texte ? $date : null;
    }
}
