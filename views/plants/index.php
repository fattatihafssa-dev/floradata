<?php require __DIR__ . '/../header.php'; ?>
<h2>Plantes</h2>
<p><a href="index.php?action=create">Ajouter une plante</a></p>
<form method="get">
    <input type="text" name="recherche" placeholder="Nom" value="<?= e($recherche) ?>">
    <select name="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $c) : ?>
            <option value="<?= e($c['id']) ?>" <?= $categorie == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Filtrer</button>
</form>
<table>
    <tr><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
    <?php foreach ($plantes as $p) : ?>
    <tr class="<?= $p['stock'] <= $p['seuil'] ? 'critique' : '' ?>">
        <td><?= e($p['nom']) ?></td>
        <td><?= e($p['categorie']) ?></td>
        <td><?= e($p['prix']) ?> DH</td>
        <td><?= e($p['stock']) ?></td>
        <td>
            <a href="index.php?action=edit&id=<?= e($p['id']) ?>">Modifier</a>
            <form method="post" action="index.php?action=delete" style="display:inline"
                  onsubmit="return confirm('Supprimer cette plante ?')">
                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                <button>Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
