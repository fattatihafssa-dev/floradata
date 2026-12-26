<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../fonctions.php';
require __DIR__ . '/../models/Plant.php';
require __DIR__ . '/../models/Order.php';
$chiffres = getChiffres($pdo);
$ca = getChiffreAffaires($pdo);
$critiques = getStockCritique($pdo);
require __DIR__ . '/../views/dashboard/index.php';
