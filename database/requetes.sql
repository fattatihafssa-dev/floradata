USE floradesk;
SET NAMES utf8mb4;

-- 1. Plantes et catégories
SELECT p.nom, c.nom FROM plante p
JOIN categorie c ON c.id = p.categorie_id
ORDER BY p.nom;

-- 2. Stock critique
SELECT * FROM plante WHERE stock <= seuil_alerte;

-- 3. Plantes par catégorie
SELECT c.nom, COUNT(p.id) FROM categorie c
LEFT JOIN plante p ON p.categorie_id = c.id
GROUP BY c.id;

-- 4. Valeur du stock par catégorie
SELECT c.nom, SUM(p.prix * p.stock) FROM categorie c
LEFT JOIN plante p ON p.categorie_id = c.id
GROUP BY c.id;

-- 5. Plantes jamais commandées
SELECT nom FROM plante
WHERE id NOT IN (SELECT plante_id FROM ligne_commande);

-- 6. Clients sans commande
SELECT nom FROM client
WHERE id NOT IN (SELECT client_id FROM commande);

-- 7. Détail de la commande 1
SELECT p.nom, l.quantite, l.quantite * l.prix_unitaire AS sous_total
FROM ligne_commande l
JOIN plante p ON p.id = l.plante_id
WHERE l.commande_id = 1;

-- 8. Total par commande
SELECT commande_id, SUM(quantite * prix_unitaire) FROM ligne_commande
GROUP BY commande_id;

-- 9. Chiffre d'affaires par ville
SELECT c.ville, SUM(l.quantite * l.prix_unitaire) FROM client c
JOIN commande co ON co.client_id = c.id
JOIN ligne_commande l ON l.commande_id = co.id
WHERE co.statut = 'livrée'
GROUP BY c.ville;