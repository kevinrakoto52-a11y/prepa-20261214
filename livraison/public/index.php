<?php

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // erreur SQL = exception visible
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // résultats = tableaux ['colonne' => valeur]
    $pdo->exec('PRAGMA foreign_keys = ON');                              // active les clés étrangères (à chaque connexion)
});

Flight::set('flight.views.path', $config['views_path']);

require __DIR__ . '/../app/config/routes.php';

Flight::start();
