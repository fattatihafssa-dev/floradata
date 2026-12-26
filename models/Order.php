<?php
function getCommandes($pdo) {
    return requete($pdo, "SELECT co.id_commande AS id, co.date_commande, co.statut, cl.nom AS client,
            COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
        FROM commandes co
        JOIN clients cl ON cl.id_client = co.id_client
        LEFT JOIN lignes_commande l ON l.id_commande = co.id_commande
        GROUP BY co.id_commande, co.date_commande, co.statut, cl.nom
        ORDER BY co.date_commande DESC")->fetchAll();
}

function getCommande($pdo, $id) {
    return requete($pdo, "SELECT co.id_commande AS id, cl.nom, cl.email, cl.telephone,
            (SELECT SUM(quantite * prix_unitaire) FROM lignes_commande
             WHERE id_commande = co.id_commande) AS total
        FROM commandes co JOIN clients cl ON cl.id_client = co.id_client
        WHERE co.id_commande = ?", [$id])->fetch();
}

function getLignes($pdo, $id) {
    return requete($pdo, "SELECT p.nom, l.quantite, l.prix_unitaire,
            l.quantite * l.prix_unitaire AS sous_total
        FROM lignes_commande l JOIN plantes p ON p.id_plante = l.id_plante
        WHERE l.id_commande = ?", [$id])->fetchAll();
}

function getChiffreAffaires($pdo) {
    return requete($pdo, "SELECT COALESCE(SUM(l.quantite * l.prix_unitaire), 0)
        FROM lignes_commande l JOIN commandes co ON co.id_commande = l.id_commande
        WHERE co.statut = ?", ['livrée'])->fetchColumn();
}
