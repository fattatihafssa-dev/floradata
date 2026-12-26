
USE floradesk;

-- 5 catégories (la catégorie 5 est vide exprès, pour tester la requête 3)
INSERT INTO categories (id_categorie, nom) VALUES
(1, 'Plantes d''intérieur'),
(2, 'Cactus et succulentes'),
(3, 'Arbustes'),
(4, 'Aromatiques'),
(5, 'Bulbes');

-- 15 plantes (id, nom, prix_vente, stock, seuil_alerte, id_categorie)
-- Stock critique : Ficus, Echeveria, Hortensia, Menthe
INSERT INTO plantes (id_plante, nom, prix_vente, stock, seuil_alerte, id_categorie) VALUES
(1,  'Monstera',       25.00, 12,  5, 1),
(2,  'Ficus Benjamina', 32.00,  4,  5, 1),
(3,  'Pothos',         12.50, 20,  8, 1),
(4,  'Orchidée',       28.00,  7,  3, 1),
(5,  'Yucca',          20.00,  8,  4, 1),
(6,  'Echeveria',       8.50,  3,  5, 2),
(7,  'Cactus Cierge',  15.00, 10,  4, 2),
(8,  'Aloe Vera',       9.90, 25, 10, 2),
(9,  'Hortensia',      18.00,  2,  4, 3),
(10, 'Laurier-rose',   22.00,  9,  3, 3),
(11, 'Rosier',         14.00, 15,  5, 3),
(12, 'Basilic',         3.50, 50, 20, 4),
(13, 'Menthe',          3.00,  6, 10, 4),
(14, 'Romarin',         4.50, 30, 10, 4),
(15, 'Lavande',         6.50, 40, 15, 4);

-- 4 fournisseurs
INSERT INTO fournisseurs (id_fournisseur, nom, ville, telephone) VALUES
(1, 'Atlas Plantes',   'Marrakech',  '0524 11 22 33'),
(2, 'Verdi Pépinière', 'Casablanca', '0522 44 55 66'),
(3, 'Jardins du Sud',  'Agadir',     '0528 77 88 99'),
(4, 'Flora Import',    'Rabat',      '0537 12 34 56');

-- Qui fournit quoi, à quel prix d'achat (id_plante, id_fournisseur, prix_achat)
INSERT INTO plante_fournisseur (id_plante, id_fournisseur, prix_achat) VALUES
(1, 1, 15.00), (1, 2, 17.00),
(2, 2, 20.00), (2, 4, 19.00),
(3, 1,  7.00),
(4, 4, 18.00), (4, 2, 20.00),
(5, 1, 12.00),
(6, 3,  4.00), (6, 1,  5.00),
(7, 3,  9.00),
(8, 3,  5.50), (8, 1,  6.00),
(9, 2, 11.00),
(10, 2, 14.00), (10, 4, 13.50),
(11, 1,  8.00),
(12, 3,  1.50), (12, 2,  2.00),
(13, 3,  1.20),
(14, 1,  2.50), (14, 3,  2.20),
(15, 3,  3.50), (15, 1,  4.00);

-- 8 clients (le client 8 n'a jamais commandé)
INSERT INTO clients (id_client, nom, ville, telephone, email) VALUES
(1, 'Sara Benali',      'Casablanca', '0661 10 20 30', 'sara.benali@example.com'),
(2, 'Omar El Idrissi',  'Rabat',      '0662 11 21 31', 'omar.idrissi@example.com'),
(3, 'Lina Amrani',      'Marrakech',  '0663 12 22 32', 'lina.amrani@example.com'),
(4, 'Adam Berrada',     'Casablanca', '0664 13 23 33', 'adam.berrada@example.com'),
(5, 'Nadia Tazi',       'Agadir',     '0665 14 24 34', 'nadia.tazi@example.com'),
(6, 'Youssef Alaoui',   'Rabat',      '0666 15 25 35', 'youssef.alaoui@example.com'),
(7, 'Imane Fassi',      'Marrakech',  '0667 16 26 36', 'imane.fassi@example.com'),
(8, 'Karim Chraibi',    'Casablanca', '0668 17 27 37', 'karim.chraibi@example.com');

-- 10 commandes (id, date, statut, id_client)
INSERT INTO commandes (id_commande, date_commande, statut, id_client) VALUES
(1,  '2026-11-03', 'livrée',     1),
(2,  '2026-11-05', 'livrée',     2),
(3,  '2026-11-10', 'livrée',     3),
(4,  '2026-11-12', 'en attente', 1),
(5,  '2026-11-15', 'livrée',     4),
(6,  '2026-11-20', 'annulée',    5),
(7,  '2026-11-25', 'livrée',     6),
(8,  '2026-12-01', 'en attente', 2),
(9,  '2026-12-05', 'livrée',     7),
(10, '2026-12-10', 'livrée',     1);

-- Contenu des commandes (id_commande, id_plante, quantite, prix_unitaire)
-- Jamais commandées : Yucca (5), Rosier (11), Lavande (15)
-- Commande 5 : Monstera à 23.00 (ancien prix), pour montrer le prix « au moment de la commande »
INSERT INTO lignes_commande (id_commande, id_plante, quantite, prix_unitaire) VALUES
(1, 1,  2, 25.00), (1, 12, 5, 3.50),  (1, 3, 1, 12.50),
(2, 2,  1, 32.00), (2, 4,  1, 28.00),
(3, 6,  5,  8.50), (3, 7,  2, 15.00),
(4, 9,  2, 18.00), (4, 13, 6,  3.00),
(5, 1,  1, 23.00), (5, 8,  3,  9.90), (5, 14, 4, 4.50),
(6, 10, 1, 22.00),
(7, 3,  3, 12.50), (7, 12, 10, 3.50),
(8, 2,  2, 32.00),
(9, 4,  2, 28.00), (9, 6,  2,  8.50),
(10, 1, 3, 25.00), (10, 8, 2,  9.90), (10, 13, 5, 3.00);
