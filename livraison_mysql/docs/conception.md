# Étape 1 : conception de la base

## 1. Règles de gestion
1. Une tournée est faite par un seul livreur, avec une seule moto : on ne change pas de moto en cours de tournée.
2. Un livreur peut utiliser une autre moto d'un jour à l'autre.
3. Une tournée suit un trajet : un dépôt de départ et une zone de livraison (aller puis retour).
4. La distance est connue à l'avance pour chaque couple (dépôt, zone), unique.
5. Chaque tournée a une date-heure de début et de fin (fin > début), une recette et un montant de carburant (>= 0).
6. Les kilomètres d'une tournée (aller-retour) sont figés à la saisie.
7. Un livreur ou une moto ne peut pas avoir deux tournées qui se chevauchent.
8. Une moto peut subir plusieurs pannes. Sans date de fin, la panne est en cours.
9. Une moto en panne ne peut pas faire de tournée.
10. Le versement d'une journée est le total des recettes de la moto ce jour-là.
11. Le livreur gagne 25 % du versement s'il atteint le minimum de la moto, sinon 8 %.
12. Le minimum et les pourcentages sont datés : on ajoute une ligne, sans modifier l'ancienne.

Les règles 7 et 9 ne sont pas garanties par le script SQL : elles seront contrôlées à la saisie (étape 3).

## 2. MCD (Merise)
![MCD](mcd.png)

PARAMETRE_SALAIRE n'a pas d'association : il s'applique à toute la coopérative, selon la date.

## 3. MLD
Notation : **PK** en gras, # = clé étrangère.

- livreur(**id_livreur**, nom_livreur)
- moto(**id_moto**, nom, immatriculation UNIQUE)
- depot(**id_depot**, nom UNIQUE)
- zone(**id_zone**, nom UNIQUE)
- trajet(**id_trajet**, #id_depot, #id_zone, distance_km), UNIQUE(id_depot, id_zone)
- tournee(**id_tournee**, #id_livreur, #id_moto, #id_trajet, date_debut, date_fin, kilometres, recette, carburant)
- panne(**id_panne**, #id_moto, date_debut, date_fin NULL, motif)
- versement_minimum(**id_versement_minimum**, #id_moto, date_effet, montant), UNIQUE(id_moto, date_effet)
- parametre_salaire(**id_parametre**, date_effet UNIQUE, taux_atteint, taux_inferieur)

## 4. Choix de conception
- Le dépôt et la zone d'une tournée s'obtiennent par `id_trajet`. Les répéter dans `tournee` créerait une redondance.
- La valeur applicable à une date est celle dont `date_effet` est la plus récente, sans dépasser cette date.
- La disponibilité n'est pas stockée : elle se déduit de la table `panne`.

Les scripts correspondants sont `database/create_tables.sql` (tables) et `database/insert_data.sql` (données).
