<?php


use App\Controllers\LivraisonController;

Flight::route('GET /',      [LivraisonController::class, 'showForm']); // affiche le formulaire
Flight::route('POST /',     [LivraisonController::class, 'save']);     // enregistre le formulaire
Flight::route('GET /liste', [LivraisonController::class, 'liste']);    // tableau des livraisons
Flight::route('GET /total', [LivraisonController::class, 'total']);    // totaux par moto
