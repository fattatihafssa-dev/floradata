<?php
require __DIR__ . '/../controllers/OrderController.php';

if (isset($_GET['id'])) {
    detailCommande($pdo, $_GET['id']);
} else {
    listeCommandes($pdo);
}
