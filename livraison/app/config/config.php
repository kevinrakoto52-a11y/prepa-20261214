<?php
// Réglages de l'application (à adapter à votre poste).
$db = [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'name'     => 'livraison_moto',
    'user'     => 'root',
    'password' => '',          // XAMPP : vide par défaut
];

return [
    'db_dsn'      => "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4",
    'db_user'     => $db['user'],
    'db_password' => $db['password'],
    'views_path'  => __DIR__ . '/../views',
];
