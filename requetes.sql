
USE floradesk;
SET NAMES utf8mb4;
 
-- 1. Plantes avec leur catégorie, triées par nom
SELECT p.nom AS plante, c.nom AS categorie
FROM plante p
INNER JOIN categorie c ON c.id = p.categorie_id
ORDER BY p.nom;
 
-- 2. Plantes en stock critique
SELECT nom, stock, seuil_alerte FROM plante
WHERE stock <= seuil_alerte;
 
-- 3. Nombre de plantes par catégorie (vides comprises)
SELECT c.nom, COUNT(p.id) AS nb_plantes
FROM categorie c
LEFT JOIN plante p ON p.categorie_id = c.id
GROUP BY c.id, c.nom;
 
-- 4. Valeur du stock par catégorie
SELECT c.nom, COALESCE(SUM(p.prix * p.stock), 0) AS valeur_stock
FROM categorie c
LEFT JOIN plante p ON p.categorie_id = c.id
GROUP BY c.id, c.nom;
 
-- 5. Plantes jamais commandées
SELECT p.nom FROM plante p
LEFT JOIN ligne_commande l ON l.plante_id = p.id
WHERE l.plante_id IS NULL;
 
-- 6. Clients qui n'ont jamais commandé
SELECT c.nom FROM client c
LEFT JOIN commande co ON co.client_id = c.id
WHERE co.id IS NULL;
 
-- 7. Détail de la commande n°1
SELECT p.nom, l.quantite, l.prix_unitaire,
       l.quantite * l.prix_unitaire AS sous_total
FROM ligne_commande l
INNER JOIN plante p ON p.id = l.plante_id
WHERE l.commande_id = 1;
 
-- 8. Total de chaque commande
SELECT commande_id, SUM(quantite * prix_unitaire) AS total
FROM ligne_commande
GROUP BY commande_id;
 
-- 9. Chiffre d'affaires par ville (commandes livrées)
SELECT c.ville, SUM(l.quantite * l.prix_unitaire) AS chiffre_affaires
FROM client c
INNER JOIN commande co ON co.client_id = c.id
INNER JOIN ligne_commande l ON l.commande_id = co.id
WHERE co.statut = 'livrée'
GROUP BY c.ville
ORDER BY chiffre_affaires DESC;
