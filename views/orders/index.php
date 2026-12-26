<?php require __DIR__ . '/../header.php'; ?>
<h2>Commandes</h2>
<table>
    <tr><th>Client</th><th>Date</th><th>Statut</th><th>Total</th><th></th></tr>
    <?php foreach ($commandes as $c) : ?>
    <tr>
        <td><?= e($c['client']) ?></td>
        <td><?= e($c['date_commande']) ?></td>
        <td><?= e($c['statut']) ?></td>
        <td><?= e($c['total']) ?> DH</td>
        <td><a href="index.php?id=<?= e($c['id']) ?>">Détail</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
