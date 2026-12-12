-- ============================================
-- Sellio - Script SQL (MPD)
-- Base de données MySQL (utf8mb4)
-- ============================================

DROP DATABASE IF EXISTS sellio_db;
CREATE DATABASE sellio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sellio_db;

-- ----------------------------
-- Table: utilisateurs
-- ----------------------------
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(30) NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin','stock','caissier','client') NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    tentatives INT NOT NULL DEFAULT 0,
    derniere_connexion DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- Table: categories
-- ----------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: parametres
-- ----------------------------
CREATE TABLE parametres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_magasin VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NULL,
    telephone VARCHAR(30) NULL,
    taux_tva DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    devise VARCHAR(10) NOT NULL DEFAULT 'DH',
    logo VARCHAR(255) NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: journal
-- ----------------------------
CREATE TABLE journal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip VARCHAR(45) NULL,
    date_action DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_journal_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: produits
-- ----------------------------
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    code_barres VARCHAR(50) NOT NULL UNIQUE,
    prix_achat DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    prix_vente DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    seuil_alerte INT NOT NULL DEFAULT 5,
    date_peremption DATE NULL,
    image VARCHAR(255) NULL,
    categorie_id INT NOT NULL,
    CONSTRAINT fk_produit_categorie FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: fournisseurs
-- ----------------------------
CREATE TABLE fournisseurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(30) NULL,
    adresse VARCHAR(255) NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: approvisionnements
-- ----------------------------
CREATE TABLE approvisionnements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    fournisseur_id INT NOT NULL,
    gestionnaire_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_achat DECIMAL(10,2) NOT NULL,
    date_appro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appro_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT,
    CONSTRAINT fk_appro_fournisseur FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id) ON DELETE RESTRICT,
    CONSTRAINT fk_appro_gestionnaire FOREIGN KEY (gestionnaire_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: mouvements_stock
-- ----------------------------
CREATE TABLE mouvements_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    type ENUM('entree','sortie','ajustement') NOT NULL,
    quantite INT NOT NULL,
    motif VARCHAR(255) NULL,
    date_mouvement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mvt_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: inventaires
-- ----------------------------
CREATE TABLE inventaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    gestionnaire_id INT NOT NULL,
    stock_theorique INT NOT NULL,
    stock_reel INT NOT NULL,
    date_inventaire DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_inv_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT,
    CONSTRAINT fk_inv_gestionnaire FOREIGN KEY (gestionnaire_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: caisses
-- ----------------------------
CREATE TABLE caisses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    caissier_id INT NOT NULL,
    date_ouverture DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_fermeture DATETIME NULL,
    fond_initial DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_encaisse DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    ecart DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_caisse_caissier FOREIGN KEY (caissier_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: ventes
-- ----------------------------
CREATE TABLE ventes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_vente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    remise DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    caisse_id INT NOT NULL,
    caissier_id INT NOT NULL,
    client_id INT NULL,
    CONSTRAINT fk_vente_caisse FOREIGN KEY (caisse_id) REFERENCES caisses(id) ON DELETE RESTRICT,
    CONSTRAINT fk_vente_caissier FOREIGN KEY (caissier_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT,
    CONSTRAINT fk_vente_client FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Table: lignes_vente
-- ----------------------------
CREATE TABLE lignes_vente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vente_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_ligne_vente FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE,
    CONSTRAINT fk_ligne_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: paiements
-- ----------------------------
CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vente_id INT NOT NULL,
    mode ENUM('especes','carte') NOT NULL,
    montant_recu DECIMAL(10,2) NOT NULL,
    monnaie_rendue DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_paiement_vente FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Table: retours
-- ----------------------------
CREATE TABLE retours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vente_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    motif VARCHAR(255) NULL,
    statut ENUM('demande','accepte','refuse') NOT NULL DEFAULT 'demande',
    date_retour DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_retour_vente FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE RESTRICT,
    CONSTRAINT fk_retour_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: cartes_fidelite
-- ----------------------------
CREATE TABLE cartes_fidelite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL UNIQUE,
    code_carte VARCHAR(30) NOT NULL UNIQUE,
    points INT NOT NULL DEFAULT 0,
    niveau ENUM('Bronze','Argent','Or') NOT NULL DEFAULT 'Bronze',
    CONSTRAINT fk_carte_client FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Table: promotions
-- ----------------------------
CREATE TABLE promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    pourcentage DECIMAL(5,2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    CONSTRAINT fk_promo_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Table: avis
-- ----------------------------
CREATE TABLE avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    produit_id INT NOT NULL,
    note INT NOT NULL,
    commentaire TEXT NULL,
    date_avis DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_avis_client FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    CONSTRAINT fk_avis_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Table: reclamations
-- ----------------------------
CREATE TABLE reclamations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    vente_id INT NOT NULL,
    message TEXT NOT NULL,
    statut ENUM('ouverte','traitee') NOT NULL DEFAULT 'ouverte',
    date_reclamation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reclamation_client FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    CONSTRAINT fk_reclamation_vente FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------
-- Table: favoris
-- ----------------------------
CREATE TABLE favoris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    produit_id INT NOT NULL,
    CONSTRAINT fk_favori_client FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    CONSTRAINT fk_favori_produit FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- DONNEES DE TEST
-- ============================================

-- Utilisateurs (mots de passe hachés)
INSERT INTO utilisateurs (id, nom, email, mot_de_passe, role, actif, tentatives, derniere_connexion, created_at) VALUES
(1, 'Admin Sellio', 'admin@sellio.ma', '$2y$10$QHvudzqCS.1H/RSP/LJlv.v/2ZGwAe4otp/P8JXmR7IheN6.UlKFa', 'admin', 1, 0, NULL, '2026-04-01 09:00:00'),
(2, 'Stock Manager', 'stock@sellio.ma', '$2y$10$RfNgJIuBww4/h4FKz8ke0OqBvOBFG98u7blt7BJvrrNVHQ7vBAuqu', 'stock', 1, 0, NULL, '2026-04-01 09:05:00'),
(3, 'Caissier One', 'caissier@sellio.ma', '$2y$10$oM9F9IapRD.WOGiP3D3teuGNACkTF8BFUx9D3ymYs8Y8P3IpqagDO', 'caissier', 1, 0, NULL, '2026-04-01 09:10:00'),
(4, 'Client Demo', 'client@sellio.ma', '$2y$10$2dob63vtUhyS3a5g1POC2Oz.xw1PlypmGrcYFerCXXpGOc98vvVX6', 'client', 1, 0, NULL, '2026-04-01 09:15:00');

-- Categories
INSERT INTO categories (id, nom, description) VALUES
(1, 'Boissons', 'Boissons chaudes et froides'),
(2, 'Épicerie', 'Produits alimentaires de base'),
(3, 'Hygiène', 'Produits d''hygiène et soins'),
(4, 'Snacks', 'Biscuits, chips et en-cas');

-- Fournisseurs
INSERT INTO fournisseurs (id, nom, telephone, adresse) VALUES
(1, 'Distrib Maro', '0522001122', 'Zone Industrielle, Casablanca'),
(2, 'Atlas Food', '0537003344', 'Quartier Industriel, Fès');

-- Parametres
INSERT INTO parametres (id, nom_magasin, adresse, telephone, taux_tva, devise, logo) VALUES
(1, 'Sellio Market', '12 Avenue Mohammed V, Rabat', '0537000000', 20.00, 'DH', NULL);

-- Produits (15) - stocks ajustés pour rester cohérents après ventes de test
INSERT INTO produits (id, nom, code_barres, prix_achat, prix_vente, stock, seuil_alerte, date_peremption, image, categorie_id) VALUES
(1, 'Eau minérale 1.5L',        '100000000001',  3.00,  5.00, 45, 10, '2027-01-01', NULL, 1),
(2, 'Jus d''orange 1L',          '100000000002',  6.00,  9.00, 41,  8, '2026-12-01', NULL, 1),
(3, 'Soda Cola 1L',              '100000000003',  5.00,  8.00, 41,  8, '2026-11-15', NULL, 1),
(4, 'Lait UHT 1L',               '100000000004',  7.00, 10.00, 44, 10, '2026-08-20', NULL, 2),
(5, 'Sucre 1kg',                 '100000000005',  8.00, 11.00, 41, 10, '2028-01-01', NULL, 2),
(6, 'Farine 1kg',                '100000000006',  4.00,  6.00, 41, 10, '2027-06-01', NULL, 2),
(7, 'Riz 1kg',                   '100000000007',  9.00, 13.00, 44, 10, '2028-03-01', NULL, 2),
(8, 'Huile 1L',                  '100000000008', 14.00, 19.00, 41,  6, '2027-05-01', NULL, 2),
(9, 'Savon',                     '100000000009',  3.00,  5.00, 41, 10, NULL,         NULL, 3),
(10, 'Shampoing',                 '100000000010', 18.00, 25.00, 44,  5, '2028-01-01', NULL, 3),
(11, 'Dentifrice',                '100000000011', 10.00, 15.00, 42,  6, '2027-09-01', NULL, 3),
(12, 'Biscuits',                  '100000000012',  6.00,  9.00, 44,  8, '2026-10-01', NULL, 4),
(13, 'Chips',                     '100000000013',  4.00,  7.00, 46,  8, '2026-09-15', NULL, 4),
(14, 'Chocolat',                  '100000000014',  7.00, 11.00, 44,  8, '2026-12-20', NULL, 4),
(15, 'Yaourt pack',               '100000000015',  8.00, 12.00, 44,  6, '2026-05-20', NULL, 2);

-- Approvisionnements initiaux
INSERT INTO approvisionnements (id, produit_id, fournisseur_id, gestionnaire_id, quantite, prix_achat, date_appro) VALUES
(1, 1, 1, 2, 50, 3.00, '2026-04-10 10:00:00'),
(2, 2, 1, 2, 50, 6.00, '2026-04-10 10:05:00'),
(3, 3, 1, 2, 50, 5.00, '2026-04-10 10:10:00'),
(4, 4, 2, 2, 50, 7.00, '2026-04-10 10:15:00'),
(5, 5, 2, 2, 50, 8.00, '2026-04-10 10:20:00'),
(6, 6, 2, 2, 50, 4.00, '2026-04-10 10:25:00'),
(7, 7, 2, 2, 50, 9.00, '2026-04-10 10:30:00'),
(8, 8, 2, 2, 50, 14.00, '2026-04-10 10:35:00'),
(9, 9, 1, 2, 50, 3.00, '2026-04-10 10:40:00'),
(10,10,1, 2, 50, 18.00,'2026-04-10 10:45:00'),
(11,11,1, 2, 50, 10.00,'2026-04-10 10:50:00'),
(12,12,1, 2, 50, 6.00, '2026-04-10 10:55:00'),
(13,13,1, 2, 50, 4.00, '2026-04-10 11:00:00'),
(14,14,1, 2, 50, 7.00, '2026-04-10 11:05:00'),
(15,15,2, 2, 50, 8.00, '2026-04-10 11:10:00');

-- Mouvements d'entrée initiaux
INSERT INTO mouvements_stock (id, produit_id, type, quantite, motif, date_mouvement) VALUES
(1, 1, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:00:00'),
(2, 2, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:05:00'),
(3, 3, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:10:00'),
(4, 4, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:15:00'),
(5, 5, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:20:00'),
(6, 6, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:25:00'),
(7, 7, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:30:00'),
(8, 8, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:35:00'),
(9, 9, 'entree', 50, 'Approvisionnement initial', '2026-04-10 10:40:00'),
(10,10,'entree', 50, 'Approvisionnement initial', '2026-04-10 10:45:00'),
(11,11,'entree', 50, 'Approvisionnement initial', '2026-04-10 10:50:00'),
(12,12,'entree', 50, 'Approvisionnement initial', '2026-04-10 10:55:00'),
(13,13,'entree', 50, 'Approvisionnement initial', '2026-04-10 11:00:00'),
(14,14,'entree', 50, 'Approvisionnement initial', '2026-04-10 11:05:00'),
(15,15,'entree', 50, 'Approvisionnement initial', '2026-04-10 11:10:00');

-- Caisse (ouverte puis utilisée pour les ventes de test)
INSERT INTO caisses (id, caissier_id, date_ouverture, date_fermeture, fond_initial, total_encaisse, ecart) VALUES
(1, 3, '2026-04-27 08:30:00', NULL, 200.00, 0.00, 0.00);

-- Carte fidélité du client demo
INSERT INTO cartes_fidelite (id, client_id, code_carte, points, niveau) VALUES
(1, 4, 'FID000000001', 120, 'Bronze');

INSERT INTO ventes (id,date_vente,total,remise,caisse_id,caissier_id,client_id) VALUES
(1,'2026-04-27 19:07:00',30.00,0.00,1,3,NULL),
(2,'2026-04-28 20:14:00',90.00,0.00,1,3,NULL),
(3,'2026-04-29 21:21:00',18.00,0.00,1,3,NULL),
(4,'2026-04-30 22:28:00',77.00,0.00,1,3,4),
(5,'2026-05-01 23:35:00',53.00,5.00,1,3,NULL),
(6,'2026-05-03 00:42:00',5.00,0.00,1,3,NULL),
(7,'2026-05-04 01:49:00',82.00,0.00,1,3,NULL),
(8,'2026-05-05 02:56:00',107.00,0.00,1,3,4),
(9,'2026-05-05 18:03:00',11.00,0.00,1,3,NULL),
(10,'2026-05-06 19:10:00',63.00,5.00,1,3,NULL),
(11,'2026-05-07 20:17:00',70.00,0.00,1,3,NULL),
(12,'2026-05-08 21:24:00',28.00,0.00,1,3,4),
(13,'2026-05-09 22:31:00',88.00,0.00,1,3,NULL),
(14,'2026-05-10 23:38:00',79.00,0.00,1,3,NULL),
(15,'2026-04-28 00:45:00',9.00,5.00,1,3,NULL),
(16,'2026-04-29 01:52:00',30.00,0.00,1,3,4),
(17,'2026-04-30 02:59:00',90.00,0.00,1,3,NULL),
(18,'2026-04-30 18:06:00',18.00,0.00,1,3,NULL),
(19,'2026-05-01 19:13:00',77.00,0.00,1,3,NULL),
(20,'2026-05-02 20:20:00',53.00,5.00,1,3,4),
(21,'2026-05-03 21:27:00',5.00,0.00,1,3,NULL),
(22,'2026-05-04 22:34:00',82.00,0.00,1,3,NULL),
(23,'2026-05-05 23:41:00',107.00,0.00,1,3,NULL),
(24,'2026-05-07 00:48:00',11.00,0.00,1,3,4),
(25,'2026-05-08 01:55:00',63.00,5.00,1,3,NULL),
(26,'2026-05-09 02:02:00',70.00,0.00,1,3,NULL),
(27,'2026-05-09 18:09:00',28.00,0.00,1,3,NULL),
(28,'2026-05-10 19:16:00',88.00,0.00,1,3,4),
(29,'2026-04-27 20:23:00',79.00,0.00,1,3,NULL),
(30,'2026-04-28 21:30:00',9.00,5.00,1,3,NULL),
(31,'2026-04-29 22:37:00',30.00,0.00,1,3,NULL),
(32,'2026-04-30 23:44:00',90.00,0.00,1,3,4),
(33,'2026-05-02 00:51:00',18.00,0.00,1,3,NULL),
(34,'2026-05-03 01:58:00',77.00,0.00,1,3,NULL),
(35,'2026-05-04 02:05:00',53.00,5.00,1,3,NULL),
(36,'2026-05-04 18:12:00',5.00,0.00,1,3,4),
(37,'2026-05-05 19:19:00',82.00,0.00,1,3,NULL),
(38,'2026-05-06 20:26:00',107.00,0.00,1,3,NULL),
(39,'2026-05-07 21:33:00',11.00,0.00,1,3,NULL),
(40,'2026-05-08 22:40:00',63.00,5.00,1,3,4);

INSERT INTO lignes_vente (id,vente_id,produit_id,quantite,prix_unitaire) VALUES
(1,1,1,1,12.00),
(2,1,2,2,9.00),
(3,2,2,1,9.00),
(4,2,3,2,18.00),
(5,2,4,1,45.00),
(6,3,3,1,18.00),
(7,4,4,1,45.00),
(8,4,5,2,16.00),
(9,5,5,1,16.00),
(10,5,6,2,5.00),
(11,5,7,1,32.00),
(12,6,6,1,5.00),
(13,7,7,1,32.00),
(14,7,8,2,25.00),
(15,8,8,1,25.00),
(16,8,9,2,11.00),
(17,8,10,1,60.00),
(18,9,9,1,11.00),
(19,10,10,1,60.00),
(20,10,11,2,4.00),
(21,11,11,1,4.00),
(22,11,12,2,28.00),
(23,11,13,1,10.00),
(24,12,12,1,28.00),
(25,13,13,1,10.00),
(26,13,14,2,39.00),
(27,14,14,1,39.00),
(28,14,15,2,14.00),
(29,14,1,1,12.00),
(30,15,15,1,14.00),
(31,16,1,1,12.00),
(32,16,2,2,9.00),
(33,17,2,1,9.00),
(34,17,3,2,18.00),
(35,17,4,1,45.00),
(36,18,3,1,18.00),
(37,19,4,1,45.00),
(38,19,5,2,16.00),
(39,20,5,1,16.00),
(40,20,6,2,5.00),
(41,20,7,1,32.00),
(42,21,6,1,5.00),
(43,22,7,1,32.00),
(44,22,8,2,25.00),
(45,23,8,1,25.00),
(46,23,9,2,11.00),
(47,23,10,1,60.00),
(48,24,9,1,11.00),
(49,25,10,1,60.00),
(50,25,11,2,4.00),
(51,26,11,1,4.00),
(52,26,12,2,28.00),
(53,26,13,1,10.00),
(54,27,12,1,28.00),
(55,28,13,1,10.00),
(56,28,14,2,39.00),
(57,29,14,1,39.00),
(58,29,15,2,14.00),
(59,29,1,1,12.00),
(60,30,15,1,14.00),
(61,31,1,1,12.00),
(62,31,2,2,9.00),
(63,32,2,1,9.00),
(64,32,3,2,18.00),
(65,32,4,1,45.00),
(66,33,3,1,18.00),
(67,34,4,1,45.00),
(68,34,5,2,16.00),
(69,35,5,1,16.00),
(70,35,6,2,5.00),
(71,35,7,1,32.00),
(72,36,6,1,5.00),
(73,37,7,1,32.00),
(74,37,8,2,25.00),
(75,38,8,1,25.00),
(76,38,9,2,11.00),
(77,38,10,1,60.00),
(78,39,9,1,11.00),
(79,40,10,1,60.00),
(80,40,11,2,4.00);

INSERT INTO paiements (id,vente_id,mode,montant_recu,monnaie_rendue) VALUES
(1,1,'especes',30.00,0.00),
(2,2,'especes',90.00,0.00),
(3,3,'carte',18.00,0.00),
(4,4,'especes',80.00,3.00),
(5,5,'especes',60.00,7.00),
(6,6,'carte',5.00,0.00),
(7,7,'especes',90.00,8.00),
(8,8,'especes',110.00,3.00),
(9,9,'carte',11.00,0.00),
(10,10,'especes',70.00,7.00),
(11,11,'especes',70.00,0.00),
(12,12,'carte',28.00,0.00),
(13,13,'especes',90.00,2.00),
(14,14,'especes',80.00,1.00),
(15,15,'carte',9.00,0.00),
(16,16,'especes',30.00,0.00),
(17,17,'especes',90.00,0.00),
(18,18,'carte',18.00,0.00),
(19,19,'especes',80.00,3.00),
(20,20,'especes',60.00,7.00),
(21,21,'carte',5.00,0.00),
(22,22,'especes',90.00,8.00),
(23,23,'especes',110.00,3.00),
(24,24,'carte',11.00,0.00),
(25,25,'especes',70.00,7.00),
(26,26,'especes',70.00,0.00),
(27,27,'carte',28.00,0.00),
(28,28,'especes',90.00,2.00),
(29,29,'especes',80.00,1.00),
(30,30,'carte',9.00,0.00),
(31,31,'especes',30.00,0.00),
(32,32,'especes',90.00,0.00),
(33,33,'carte',18.00,0.00),
(34,34,'especes',80.00,3.00),
(35,35,'especes',60.00,7.00),
(36,36,'carte',5.00,0.00),
(37,37,'especes',90.00,8.00),
(38,38,'especes',110.00,3.00),
(39,39,'carte',11.00,0.00),
(40,40,'especes',70.00,7.00);

INSERT INTO mouvements_stock (id,produit_id,type,quantite,motif,date_mouvement) VALUES
(16,1,'sortie',1,'Vente #1','2026-04-27 19:07:00'),
(17,2,'sortie',2,'Vente #1','2026-04-27 19:07:00'),
(18,2,'sortie',1,'Vente #2','2026-04-28 20:14:00'),
(19,3,'sortie',2,'Vente #2','2026-04-28 20:14:00'),
(20,4,'sortie',1,'Vente #2','2026-04-28 20:14:00'),
(21,3,'sortie',1,'Vente #3','2026-04-29 21:21:00'),
(22,4,'sortie',1,'Vente #4','2026-04-30 22:28:00'),
(23,5,'sortie',2,'Vente #4','2026-04-30 22:28:00'),
(24,5,'sortie',1,'Vente #5','2026-05-01 23:35:00'),
(25,6,'sortie',2,'Vente #5','2026-05-01 23:35:00'),
(26,7,'sortie',1,'Vente #5','2026-05-01 23:35:00'),
(27,6,'sortie',1,'Vente #6','2026-05-03 00:42:00'),
(28,7,'sortie',1,'Vente #7','2026-05-04 01:49:00'),
(29,8,'sortie',2,'Vente #7','2026-05-04 01:49:00'),
(30,8,'sortie',1,'Vente #8','2026-05-05 02:56:00'),
(31,9,'sortie',2,'Vente #8','2026-05-05 02:56:00'),
(32,10,'sortie',1,'Vente #8','2026-05-05 02:56:00'),
(33,9,'sortie',1,'Vente #9','2026-05-05 18:03:00'),
(34,10,'sortie',1,'Vente #10','2026-05-06 19:10:00'),
(35,11,'sortie',2,'Vente #10','2026-05-06 19:10:00'),
(36,11,'sortie',1,'Vente #11','2026-05-07 20:17:00'),
(37,12,'sortie',2,'Vente #11','2026-05-07 20:17:00'),
(38,13,'sortie',1,'Vente #11','2026-05-07 20:17:00'),
(39,12,'sortie',1,'Vente #12','2026-05-08 21:24:00'),
(40,13,'sortie',1,'Vente #13','2026-05-09 22:31:00'),
(41,14,'sortie',2,'Vente #13','2026-05-09 22:31:00'),
(42,14,'sortie',1,'Vente #14','2026-05-10 23:38:00'),
(43,15,'sortie',2,'Vente #14','2026-05-10 23:38:00'),
(44,1,'sortie',1,'Vente #14','2026-05-10 23:38:00'),
(45,15,'sortie',1,'Vente #15','2026-04-28 00:45:00'),
(46,1,'sortie',1,'Vente #16','2026-04-29 01:52:00'),
(47,2,'sortie',2,'Vente #16','2026-04-29 01:52:00'),
(48,2,'sortie',1,'Vente #17','2026-04-30 02:59:00'),
(49,3,'sortie',2,'Vente #17','2026-04-30 02:59:00'),
(50,4,'sortie',1,'Vente #17','2026-04-30 02:59:00'),
(51,3,'sortie',1,'Vente #18','2026-04-30 18:06:00'),
(52,4,'sortie',1,'Vente #19','2026-05-01 19:13:00'),
(53,5,'sortie',2,'Vente #19','2026-05-01 19:13:00'),
(54,5,'sortie',1,'Vente #20','2026-05-02 20:20:00'),
(55,6,'sortie',2,'Vente #20','2026-05-02 20:20:00'),
(56,7,'sortie',1,'Vente #20','2026-05-02 20:20:00'),
(57,6,'sortie',1,'Vente #21','2026-05-03 21:27:00'),
(58,7,'sortie',1,'Vente #22','2026-05-04 22:34:00'),
(59,8,'sortie',2,'Vente #22','2026-05-04 22:34:00'),
(60,8,'sortie',1,'Vente #23','2026-05-05 23:41:00'),
(61,9,'sortie',2,'Vente #23','2026-05-05 23:41:00'),
(62,10,'sortie',1,'Vente #23','2026-05-05 23:41:00'),
(63,9,'sortie',1,'Vente #24','2026-05-07 00:48:00'),
(64,10,'sortie',1,'Vente #25','2026-05-08 01:55:00'),
(65,11,'sortie',2,'Vente #25','2026-05-08 01:55:00'),
(66,11,'sortie',1,'Vente #26','2026-05-09 02:02:00'),
(67,12,'sortie',2,'Vente #26','2026-05-09 02:02:00'),
(68,13,'sortie',1,'Vente #26','2026-05-09 02:02:00'),
(69,12,'sortie',1,'Vente #27','2026-05-09 18:09:00'),
(70,13,'sortie',1,'Vente #28','2026-05-10 19:16:00'),
(71,14,'sortie',2,'Vente #28','2026-05-10 19:16:00'),
(72,14,'sortie',1,'Vente #29','2026-04-27 20:23:00'),
(73,15,'sortie',2,'Vente #29','2026-04-27 20:23:00'),
(74,1,'sortie',1,'Vente #29','2026-04-27 20:23:00'),
(75,15,'sortie',1,'Vente #30','2026-04-28 21:30:00'),
(76,1,'sortie',1,'Vente #31','2026-04-29 22:37:00'),
(77,2,'sortie',2,'Vente #31','2026-04-29 22:37:00'),
(78,2,'sortie',1,'Vente #32','2026-04-30 23:44:00'),
(79,3,'sortie',2,'Vente #32','2026-04-30 23:44:00'),
(80,4,'sortie',1,'Vente #32','2026-04-30 23:44:00'),
(81,3,'sortie',1,'Vente #33','2026-05-02 00:51:00'),
(82,4,'sortie',1,'Vente #34','2026-05-03 01:58:00'),
(83,5,'sortie',2,'Vente #34','2026-05-03 01:58:00'),
(84,5,'sortie',1,'Vente #35','2026-05-04 02:05:00'),
(85,6,'sortie',2,'Vente #35','2026-05-04 02:05:00'),
(86,7,'sortie',1,'Vente #35','2026-05-04 02:05:00'),
(87,6,'sortie',1,'Vente #36','2026-05-04 18:12:00'),
(88,7,'sortie',1,'Vente #37','2026-05-05 19:19:00'),
(89,8,'sortie',2,'Vente #37','2026-05-05 19:19:00'),
(90,8,'sortie',1,'Vente #38','2026-05-06 20:26:00'),
(91,9,'sortie',2,'Vente #38','2026-05-06 20:26:00'),
(92,10,'sortie',1,'Vente #38','2026-05-06 20:26:00'),
(93,9,'sortie',1,'Vente #39','2026-05-07 21:33:00'),
(94,10,'sortie',1,'Vente #40','2026-05-08 22:40:00'),
(95,11,'sortie',2,'Vente #40','2026-05-08 22:40:00');


