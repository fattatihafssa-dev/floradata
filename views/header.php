<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>FloraDesk Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #ccc; padding: 8px; }
        .critique { background: #ffd6d6; }
        .succes { color: green; }
        .erreur { color: red; }
    </style>
</head>
<body>
<h1>FloraDesk Admin</h1>
<nav>
    <a href="/dashboard/index.php">Tableau de bord</a> |
    <a href="/plants/index.php">Plantes</a> |
    <a href="/orders/index.php">Commandes</a>
</nav>
<?php if (isset($_SESSION['message'])) : ?>
    <p class="succes"><?= e($_SESSION['message']) ?></p>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
