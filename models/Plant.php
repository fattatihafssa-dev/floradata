<?php
function getCategories($pdo) {
    return requete($pdo, "SELECT id_categorie AS id, nom FROM categories ORDER BY nom")->fetchAll();
}

function getPlantes($pdo, $recherche, $categorie) {
    $sql = "SELECT p.id_plante AS id, p.nom, p.prix_vente AS prix, p.stock,
            p.seuil_alerte AS seuil, c.nom AS categorie
        FROM plantes p
        JOIN categories c ON c.id_categorie = p.id_categorie
        WHERE p.nom LIKE ?";
    $params = ["%$recherche%"];
    if ($categorie != '') {
        $sql .= " AND p.id_categorie = ?";
        $params[] = $categorie;
    }
    return requete($pdo, $sql . " ORDER BY p.nom", $params)->fetchAll();
}

function getPlante($pdo, $id) {
    return requete($pdo, "SELECT id_plante AS id, nom, prix_vente AS prix, stock, seuil_alerte AS seuil, id_categorie AS categorie_id FROM plantes WHERE id_plante = ?", [$id])->fetch();
}

function ajouterPlante($pdo, $p) {
    requete($pdo, "INSERT INTO plantes (nom, prix_vente, stock, seuil_alerte, id_categorie) VALUES (?, ?, ?, ?, ?)",
        [$p['nom'], $p['prix'], $p['stock'], $p['seuil'], $p['categorie_id']]);
}

function modifierPlante($pdo, $id, $p) {
    requete($pdo, "UPDATE plantes SET nom = ?, prix_vente = ?, stock = ?, seuil_alerte = ?, id_categorie = ? WHERE id_plante = ?",
        [$p['nom'], $p['prix'], $p['stock'], $p['seuil'], $p['categorie_id'], $id]);
}

function dejaCommandee($pdo, $id) {
    return requete($pdo, "SELECT COUNT(*) FROM lignes_commande WHERE id_plante = ?", [$id])->fetchColumn() > 0;
}

function supprimerPlante($pdo, $id) {
    requete($pdo, "DELETE FROM plantes WHERE id_plante = ?", [$id]);
}

function getChiffres($pdo) {
    return requete($pdo, "SELECT COUNT(*) AS refs,
            COALESCE(SUM(stock), 0) AS unites,
            COALESCE(SUM(stock * prix_vente), 0) AS valeur
        FROM plantes")->fetch();
}

function getStockCritique($pdo) {
    return requete($pdo, "SELECT nom, stock, seuil_alerte AS seuil FROM plantes WHERE stock <= seuil_alerte ORDER BY nom")->fetchAll();
}
