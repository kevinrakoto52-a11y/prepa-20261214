<?php

use App\Controllers\AccueilController;
use App\Controllers\LivraisonController;

Flight::route('GET /',      [LivraisonController::class, 'showForm']); // formulaire
Flight::route('POST /',     [LivraisonController::class, 'save']);     // contrôle + enregistrement
Flight::route('GET /liste', [LivraisonController::class, 'liste']);    // liste des tournées
Flight::route('GET /total', [LivraisonController::class, 'total']);    // totaux par moto
Flight::route('GET /etat',  [AccueilController::class, 'index']);      // test de connexion
