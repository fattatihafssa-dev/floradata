-- FloraDesk : schema.sql (MySQL 8.4)
-- À lancer en premier, sur une base vide.

DROP DATABASE IF EXISTS floradesk;
CREATE DATABASE floradesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE floradesk;

-- 1 Catégories
CREATE TABLE categories (
  id_categorie INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL UNIQUE
);

-- 2 Plantes (une seule catégorie)
CREATE TABLE plantes (
  id_plante INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prix_vente DECIMAL(8,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  seuil_alerte INT NOT NULL DEFAULT 5,
  id_categorie INT NOT NULL,
  CONSTRAINT chk_prix_vente CHECK (prix_vente > 0),
  CONSTRAINT chk_stock CHECK (stock >= 0),
  CONSTRAINT chk_seuil CHECK (seuil_alerte >= 0),
  -- RESTRICT : impossible de supprimer une catégorie qui contient des plantes
  CONSTRAINT fk_plantes_categorie FOREIGN KEY (id_categorie)
    REFERENCES categories(id_categorie) ON DELETE RESTRICT
);

-- 3 Fournisseurs
CREATE TABLE fournisseurs (
  id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  ville VARCHAR(100) NOT NULL,
  telephone VARCHAR(20) NOT NULL
);

-- 4 Table de liaison plantes <-> fournisseurs
CREATE TABLE plante_fournisseur (
  id_plante INT NOT NULL,
  id_fournisseur INT NOT NULL,
  prix_achat DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (id_plante, id_fournisseur),
  CONSTRAINT chk_prix_achat CHECK (prix_achat > 0),
  CONSTRAINT fk_pf_plante FOREIGN KEY (id_plante)
    REFERENCES plantes(id_plante) ON DELETE CASCADE,
  CONSTRAINT fk_pf_fournisseur FOREIGN KEY (id_fournisseur)
    REFERENCES fournisseurs(id_fournisseur) ON DELETE CASCADE
);

-- 5 Clients
CREATE TABLE clients (
  id_client INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  ville VARCHAR(100) NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE
);

-- 6  Commandes (un seul client)
CREATE TABLE commandes (
  id_commande INT AUTO_INCREMENT PRIMARY KEY,
  date_commande DATE NOT NULL,
  statut ENUM('en attente','livrée','annulée') NOT NULL DEFAULT 'en attente',
  id_client INT NOT NULL,
  CONSTRAINT fk_commandes_client FOREIGN KEY (id_client)
    REFERENCES clients(id_client) ON DELETE RESTRICT
);

-- 7  Table de liaison commandes <-> plantes
CREATE TABLE lignes_commande (
  id_commande INT NOT NULL,
  id_plante INT NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (id_commande, id_plante),
  CONSTRAINT chk_quantite CHECK (quantite >= 1),
  CONSTRAINT chk_prix_unitaire CHECK (prix_unitaire > 0),
  CONSTRAINT fk_lc_commande FOREIGN KEY (id_commande)
    REFERENCES commandes(id_commande) ON DELETE CASCADE,
  CONSTRAINT fk_lc_plante FOREIGN KEY (id_plante)
    REFERENCES plantes(id_plante) ON DELETE RESTRICT
);