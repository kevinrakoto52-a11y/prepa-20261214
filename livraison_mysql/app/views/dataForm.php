<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nouvelle tournée</title>
</head>
<body>
<?php
$valeur = fn (string $champ) => htmlspecialchars($saisie[$champ] ?? '');
$choisi = fn (string $champ, $id) => ($saisie[$champ] ?? '') === (string) $id ? 'selected' : '';
?>
<a href="/liste">Liste des tournées</a> | <a href="/total">Totaux par moto</a>

<h2>Nouvelle tournée</h2>

<?php if ($erreurs): ?>
    <ul style="color:#b00020">
        <?php foreach ($erreurs as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="/" method="post">
    <p><label>Livreur :
        <select name="id_livreur">
            <?php foreach ($livreurs as $l): ?>
                <option value="<?= $l['id_livreur'] ?>" <?= $choisi('id_livreur', $l['id_livreur']) ?>><?= htmlspecialchars($l['nom_livreur']) ?></option>
            <?php endforeach; ?>
        </select>
    </label></p>
    <p><label>Moto :
        <select name="id_moto">
            <?php foreach ($motos as $m): ?>
                <option value="<?= $m['id_moto'] ?>" <?= $choisi('id_moto', $m['id_moto']) ?>><?= htmlspecialchars($m['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label></p>
    <p><label>Trajet :
        <select name="id_trajet">
            <?php foreach ($trajets as $t): ?>
                <option value="<?= $t['id_trajet'] ?>" <?= $choisi('id_trajet', $t['id_trajet']) ?>>
                    <?= htmlspecialchars($t['depot'] . ' → ' . $t['zone']) ?> (<?= $t['distance_km'] ?> km aller)
                </option>
            <?php endforeach; ?>
        </select>
    </label></p>
    <p><label>Date et heure de début : <input type="datetime-local" name="dateDebut" value="<?= $valeur('dateDebut') ?>" required></label></p>
    <p><label>Date et heure de fin : <input type="datetime-local" name="dateFin" value="<?= $valeur('dateFin') ?>" required></label></p>
    <p><label>Recette (Ar) : <input type="number" name="recette" min="0" step="1" value="<?= $valeur('recette') ?>" required></label></p>
    <p><label>Carburant (Ar) : <input type="number" name="carburant" min="0" step="1" value="<?= $valeur('carburant') ?>" required></label></p>
    <button type="submit">Valider</button>
</form>
</body>
</html>
