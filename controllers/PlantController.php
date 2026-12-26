<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../fonctions.php';
require_once __DIR__ . '/../models/Plant.php';

function listePlantes($pdo) {
    $recherche = trim($_GET['recherche'] ?? '');
    $categorie = $_GET['categorie'] ?? '';
    $plantes = getPlantes($pdo, $recherche, $categorie);
    $categories = getCategories($pdo);
    require __DIR__ . '/../views/plants/index.php';
}

// Ajout (id = null) et modification
function formulairePlante($pdo, $id = null) {
    $categories = getCategories($pdo);
    $plante = ['nom' => '', 'prix' => '', 'stock' => '', 'seuil' => '', 'categorie_id' => ''];
    $erreurs = [];
    if ($id !== null) {
        $plante = getPlante($pdo, $id);
        if (!$plante) {
            die('Plante introuvable');
        }
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        foreach (['nom', 'prix', 'stock', 'seuil', 'categorie_id'] as $champ) {
            $plante[$champ] = trim($_POST[$champ] ?? '');
        }
        if ($plante['nom'] == '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (!is_numeric($plante['prix']) || $plante['prix'] <= 0) {
            $erreurs[] = 'Le prix doit être supérieur à 0.';
        }
        if (!ctype_digit($plante['stock'])) {
            $erreurs[] = 'Le stock doit être un entier positif ou nul.';
        }
        if (!ctype_digit($plante['seuil'])) {
            $erreurs[] = 'Le seuil doit être un entier positif ou nul.';
        }
        if (!in_array($plante['categorie_id'], array_column($categories, 'id'))) {
            $erreurs[] = 'Choisissez une catégorie.';
        }

        if (empty($erreurs)) {
            if ($id !== null) {
                modifierPlante($pdo, $id, $plante);
                $_SESSION['message'] = 'Plante modifiée.';
            } else {
                ajouterPlante($pdo, $plante);
                $_SESSION['message'] = 'Plante ajoutée.';
            }
            header('Location: index.php');
            exit;
        }
    }
    $vue = $id !== null ? 'edit' : 'create';
    require __DIR__ . "/../views/plants/$vue.php";
}

function effacerPlante($pdo) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = $_POST['id'] ?? 0;
        if (dejaCommandee($pdo, $id)) {
            $_SESSION['message'] = 'Suppression refusée : cette plante a déjà été commandée.';
        } else {
            supprimerPlante($pdo, $id);
            $_SESSION['message'] = 'Plante supprimée.';
        }
    }
    header('Location: index.php');
    exit;
}
