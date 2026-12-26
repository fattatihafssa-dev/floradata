<?php require __DIR__ . '/../header.php'; ?>
<h2>Tableau de bord</h2>
<ul>
    <li>Références : <?= e($chiffres['refs']) ?></li>
    <li>Unités en stock : <?= e($chiffres['unites']) ?></li>
    <li>Valeur du stock : <?= e($chiffres['valeur']) ?> DH</li>
    <li>Chiffre d'affaires : <?= e($ca) ?> DH</li>
</ul>
<h3>Stock critique</h3>
<ul>
<?php foreach ($critiques as $p) : ?>
    <li><?= e($p['nom']) ?> : <?= e($p['stock']) ?> (seuil <?= e($p['seuil']) ?>)</li>
<?php endforeach; ?>
</ul>
</body>
</html>
