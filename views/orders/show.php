<?php require __DIR__ . '/../header.php'; ?>
<h2>Commande n° <?= e($commande['id']) ?></h2>
<p>Client : <?= e($commande['nom']) ?><br>
Email : <?= e($commande['email']) ?><br>
Téléphone : <?= e($commande['telephone']) ?></p>
<table>
    <tr><th>Plante</th><th>Quantité</th><th>Prix unitaire</th><th>Sous-total</th></tr>
    <?php foreach ($lignes as $l) : ?>
    <tr>
        <td><?= e($l['nom']) ?></td>
        <td><?= e($l['quantite']) ?></td>
        <td><?= e($l['prix_unitaire']) ?> DH</td>
        <td><?= e($l['sous_total']) ?> DH</td>
    </tr>
    <?php endforeach; ?>
</table>
<p><strong>Total : <?= e($commande['total']) ?> DH</strong></p>
</body>
</html>
