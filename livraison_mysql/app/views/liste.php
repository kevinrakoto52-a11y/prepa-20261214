<?php

?>
<a href="/">Retour au formulaire</a>

<table border="1">
    <thead>
        <tr>
            <th>id</th>
            <th>Livreur</th>
            <th>Moto</th>
            <th>Dépôt</th>
            <th>Zone</th>
            <th>Kilomètres</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Recette</th>
            <th>Carburant</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($livraisons as $liv): ?>
        <tr>
            <td><?= $liv['id'] ?></td>
            <td><?= htmlspecialchars($liv['nom_livreur']) ?></td>
            <td><?= htmlspecialchars($liv['moto']) ?></td>
            <td><?= htmlspecialchars($liv['depot']) ?></td>
            <td><?= htmlspecialchars($liv['zone']) ?></td>
            <td><?= $liv['kilometres'] ?></td>
            <td><?= $liv['date_debut'] ?></td>
            <td><?= $liv['date_fin'] ?></td>
            <td><?= $liv['recette'] ?></td>
            <td><?= $liv['carburant'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
