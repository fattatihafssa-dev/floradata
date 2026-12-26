<?php require __DIR__ . '/../header.php'; ?>
<h2>Modifier une plante</h2>
<?php foreach ($erreurs as $erreur) : ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>
<form method="post">
    <p>Nom : <input type="text" name="nom" value="<?= e($plante['nom']) ?>"></p>
    <p>Prix : <input type="text" name="prix" value="<?= e($plante['prix']) ?>"></p>
    <p>Stock : <input type="text" name="stock" value="<?= e($plante['stock']) ?>"></p>
    <p>Seuil : <input type="text" name="seuil" value="<?= e($plante['seuil']) ?>"></p>
    <p>Catégorie :
        <select name="categorie_id">
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $c) : ?>
                <option value="<?= e($c['id']) ?>" <?= $plante['categorie_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <button>Enregistrer</button>
</form>
</body>
</html>
