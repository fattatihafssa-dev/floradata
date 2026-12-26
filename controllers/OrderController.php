<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../fonctions.php';
require_once __DIR__ . '/../models/Order.php';

function listeCommandes($pdo) {
    $commandes = getCommandes($pdo);
    require __DIR__ . '/../views/orders/index.php';
}

function detailCommande($pdo, $id) {
    $commande = getCommande($pdo, $id);
    if (!$commande) {
        die('Commande introuvable');
    }
    $lignes = getLignes($pdo, $id);
    require __DIR__ . '/../views/orders/show.php';
}
