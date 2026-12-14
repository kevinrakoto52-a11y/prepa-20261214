# Coopérative de livraison à moto (Flight MVC + MySQL)

## Installation
1. Démarrer MySQL.
2. Importer `database/create_tables.sql` puis `database/insert_data.sql` (phpMyAdmin ou `mysql -u root -p < fichier`).
3. Adapter `app/config/config.php` (utilisateur, mot de passe).
4. `composer install`
5. `php -S localhost:8000 -t public` puis ouvrir http://localhost:8000 (test de connexion : /etat)

## Git (à faire par le groupe)
    git init
    git add .
    git commit -m "Etape 0 : preparation"
    git branch -M main
    git remote add origin <URL_DU_DEPOT>
    git push -u origin main

## Répartition (étape 0)
- Kevin : dépôt Git, installation Flight, structure MVC, répartition.
- Tokiniaina : connexion à la base, lecture du sujet et questions.
