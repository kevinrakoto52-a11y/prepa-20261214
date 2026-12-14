<?php
/*
 *  app/views/total.php  =  TOTAUX PAR MOTO
 *  QUI m'appelle ?  LivraisonController::total()  via Flight::render('total', [...])
 *  Variable reçue :  $total  (lignes de la vue SQL v_totalComplet)
 *  Les clés ($t['totalRecette'] ...) = les alias "AS ..." de la vue dans init.php.
 */
?>
<a href="/">Retour au formulaire</a>

<table border="1">
    <thead>
        <tr>
            <th>Moto</th>
            <th>Total recette</th>
            <th>Total carburant</th>
            <th>Bénéfice (recette - carburant)</th>
            <th>Total kilomètres</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($total as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['nom']) ?></td>
            <td><?= $t['totalRecette'] ?></td>
            <td><?= $t['totalCarburant'] ?></td>
            <td><?= $t['totalBenefice'] ?></td>
            <td><?= $t['totalKilometres'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
