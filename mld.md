# désigne une clé étrangère.

- livreur(id_livreur, nom_livreur)
- moto(id_moto, nom, immatriculation)
- depot(id_depot, nom)
- zone(id_zone, nom)
- trajet(id_trajet, #id_depot, #id_zone, distance_km)
- tournee(id_tournee, #id_livreur, #id_moto, #id_trajet, date_debut, date_fin, kilometres, recette, carburant)
- panne(id_panne, #id_moto, date_debut, date_fin, motif)
- versement_minimum(id_versement_minimum, #id_moto, date_effet, montant)
- parametre_salaire(id_parametre, date_effet, taux_atteint, taux_inferieur)