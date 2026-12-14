<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Coopérative de livraison moto</title>
</head>
<body>
    <h1>Coopérative de livraison à moto</h1>

    <?php if ($erreur !== null): ?>
        <p><strong>Connexion ou base en erreur :</strong> <?= htmlspecialchars($erreur) ?></p>
        <p>Vérifiez que MySQL est démarré, importez database/create_tables.sql et insert_data.sql,
           puis contrôlez app/config/config.php.</p>
    <?php else: ?>
        <p>Connexion réussie à la base <strong><?= htmlspecialchars($etat['base']) ?></strong>
           (serveur <?= htmlspecialchars($etat['version']) ?>).</p>
        <table border="1" cellpadding="4">
            <tr><th>Table</th><th>Nombre de lignes</th></tr>
            <?php foreach ($etat['tables'] as $table => $nb): ?>
                <tr><td><?= htmlspecialchars($table) ?></td><td><?= $nb ?></td></tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
