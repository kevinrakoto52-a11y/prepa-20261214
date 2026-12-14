
<a href="/liste">Voir liste Livraison</a>
<a href="/total">Voir liste Calculé</a>

<h2>Nouvelle tournée</h2>

<form action="/" method="post">
    <label>Livreur :
        <select name="id_livreur">
            <?php foreach ($livreurs as $l): ?>
                <option value="<?= $l['id_livreur'] ?>"><?= htmlspecialchars($l['nom_livreur']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    <label>Moto :
        <select name="id_moto">
            <?php foreach ($motos as $m): ?>
                <option value="<?= $m['id_moto'] ?>"><?= htmlspecialchars($m['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    <label>Début de la tournée : <input type="date" name="dateDebut" required></label>
    <br><br>
    <label>Fin de la tournée : <input type="date" name="dateFin" required></label>
    <br><br>
    <label>Lieu de livraison : <input type="text" name="lieu" required></label>
    <br><br>
    <label>Kilomètres : <input type="number" name="kilometre" required min="1"></label>
    <br><br>
    <label>Montant de la recette : <input type="number" name="recette" required min="100"></label>
    <br><br>
    <label>Montant du carburant : <input type="number" name="carburant" required min="1000"></label>
    <br><br>
    <button type="submit">Valider</button>
</form>
