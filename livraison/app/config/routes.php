<?php

use App\Controllers\AccueilController;

Flight::route('GET /', [AccueilController::class, 'index']); // page d'accueil + test de connexion
