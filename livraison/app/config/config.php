<?php
/*
 *  app/config/config.php  =  LES RÉGLAGES
 *  QUI m'appelle ?  public/index.php  ($config = require ...)
 *  Je retourne un tableau avec :
 *    - db_dsn     : où se trouve le fichier SQLite   (utilisé pour créer PDO)
 *    - views_path : où se trouvent les vues          (utilisé par Flight::render)
 */
return [
    'db_dsn'     => 'sqlite:' . __DIR__ . '/../../database/app.sqlite',
    'views_path' => __DIR__ . '/../views',
];
