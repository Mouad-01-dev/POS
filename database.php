<?php
// database.php
// Script de création de la base et des tables (style TP)
// Ouvrir ce fichier une seule fois dans le navigateur : http://localhost/sellio/database.php

include('config/Connection.php');

$connection = new Connection();

// 1) Créer la base de données
$connection->createDatabase('sellio_db');
$connection->selectDatabase('sellio_db');
$conn = $connection->conn;

// 2) Créer les tables (19 tables)
$query = "
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(30) NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    actif INT(1) NOT NULL DEFAULT 1,
    tentatives INT(11) NOT NULL DEFAULT 0,
    derniere_connexion DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

// Migration douce si la table existait deja sans telephone
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM utilisateurs LIKE 'telephone'");
if ($colCheck && mysqli_num_rows($colCheck) == 0) {
    mysqli_query($conn, "ALTER TABLE utilisateurs ADD COLUMN telephone VARCHAR(30) NULL UNIQUE AFTER email");
}

$query = "
CREATE TABLE IF NOT EXISTS categories (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS parametres (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_magasin VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NULL,
    telephone VARCHAR(30) NULL,
    taux_tva DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    devise VARCHAR(10) NOT NULL DEFAULT 'DH',
    logo VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS journal (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT(6) UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip VARCHAR(45) NULL,
    date_action DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS produits (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    code_barres VARCHAR(50) NOT NULL UNIQUE,
    prix_achat DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    prix_vente DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT(11) NOT NULL DEFAULT 0,
    seuil_alerte INT(11) NOT NULL DEFAULT 5,
    date_peremption DATE NULL,
    image VARCHAR(255) NULL,
    categorie_id INT(6) UNSIGNED NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS fournisseurs (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(30) NULL,
    adresse VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS approvisionnements (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produit_id INT(6) UNSIGNED NOT NULL,
    fournisseur_id INT(6) UNSIGNED NOT NULL,
    gestionnaire_id INT(6) UNSIGNED NOT NULL,
    quantite INT(11) NOT NULL,
    prix_achat DECIMAL(10,2) NOT NULL,
    date_appro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT,
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id) ON DELETE RESTRICT,
    FOREIGN KEY (gestionnaire_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS mouvements_stock (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produit_id INT(6) UNSIGNED NOT NULL,
    type VARCHAR(20) NOT NULL,
    quantite INT(11) NOT NULL,
    motif VARCHAR(255) NULL,
    date_mouvement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS inventaires (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produit_id INT(6) UNSIGNED NOT NULL,
    gestionnaire_id INT(6) UNSIGNED NOT NULL,
    stock_theorique INT(11) NOT NULL,
    stock_reel INT(11) NOT NULL,
    date_inventaire DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT,
    FOREIGN KEY (gestionnaire_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS caisses (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    caissier_id INT(6) UNSIGNED NOT NULL,
    date_ouverture DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_fermeture DATETIME NULL,
    fond_initial DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_encaisse DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    ecart DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (caissier_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS ventes (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date_vente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    remise DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    caisse_id INT(6) UNSIGNED NOT NULL,
    caissier_id INT(6) UNSIGNED NOT NULL,
    client_id INT(6) UNSIGNED NULL,
    FOREIGN KEY (caisse_id) REFERENCES caisses(id) ON DELETE RESTRICT,
    FOREIGN KEY (caissier_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT,
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS lignes_vente (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vente_id INT(6) UNSIGNED NOT NULL,
    produit_id INT(6) UNSIGNED NOT NULL,
    quantite INT(11) NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS paiements (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vente_id INT(6) UNSIGNED NOT NULL,
    mode VARCHAR(20) NOT NULL,
    montant_recu DECIMAL(10,2) NOT NULL,
    monnaie_rendue DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS retours (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vente_id INT(6) UNSIGNED NOT NULL,
    produit_id INT(6) UNSIGNED NOT NULL,
    quantite INT(11) NOT NULL,
    motif VARCHAR(255) NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'demande',
    date_retour DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE RESTRICT,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS cartes_fidelite (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT(6) UNSIGNED NOT NULL UNIQUE,
    code_carte VARCHAR(30) NOT NULL UNIQUE,
    points INT(11) NOT NULL DEFAULT 0,
    niveau VARCHAR(20) NOT NULL DEFAULT 'Bronze',
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS promotions (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produit_id INT(6) UNSIGNED NOT NULL,
    pourcentage DECIMAL(5,2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS avis (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT(6) UNSIGNED NOT NULL,
    produit_id INT(6) UNSIGNED NOT NULL,
    note INT(11) NOT NULL,
    commentaire TEXT NULL,
    date_avis DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS reclamations (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT(6) UNSIGNED NOT NULL,
    vente_id INT(6) UNSIGNED NOT NULL,
    message TEXT NOT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'ouverte',
    date_reclamation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

$query = "
CREATE TABLE IF NOT EXISTS favoris (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT(6) UNSIGNED NOT NULL,
    produit_id INT(6) UNSIGNED NOT NULL,
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$connection->createTable($query);

// 3) Insérer les données de test (si la table utilisateurs est vide)
$check = mysqli_query($conn, "SELECT COUNT(*) as total FROM utilisateurs");
$row = mysqli_fetch_assoc($check);

if ($row && intval($row['total']) == 0) {

    // Utilisateurs (mots de passe hachés)
    $passAdmin = password_hash('Admin@123', PASSWORD_DEFAULT);
    $passStock = password_hash('Stock@123', PASSWORD_DEFAULT);
    $passCaissier = password_hash('Caissier@123', PASSWORD_DEFAULT);
    $passClient = password_hash('Client@123', PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO utilisateurs (id, nom, email, mot_de_passe, role, actif, tentatives, created_at) VALUES
        (1, 'Admin Sellio', 'admin@sellio.ma', '$passAdmin', 'admin', 1, 0, '2026-04-01 09:00:00'),
        (2, 'Stock Manager', 'stock@sellio.ma', '$passStock', 'stock', 1, 0, '2026-04-01 09:05:00'),
        (3, 'Caissier One', 'caissier@sellio.ma', '$passCaissier', 'caissier', 1, 0, '2026-04-01 09:10:00'),
        (4, 'Client Demo', 'client@sellio.ma', '$passClient', 'client', 1, 0, '2026-04-01 09:15:00')");

    // Catégories
    mysqli_query($conn, "INSERT INTO categories (id, nom, description) VALUES
        (1, 'Boissons', 'Boissons chaudes et froides'),
        (2, 'Épicerie', 'Produits alimentaires de base'),
        (3, 'Hygiène', 'Produits d''hygiène et soins'),
        (4, 'Snacks', 'Biscuits, chips et en-cas')");

    // Fournisseurs
    mysqli_query($conn, "INSERT INTO fournisseurs (id, nom, telephone, adresse) VALUES
        (1, 'Distrib Maroc', '0522001122', 'Zone Industrielle, Casablanca'),
        (2, 'Atlas Food', '0537003344', 'Quartier Industriel, Fès')");

    // Paramètres
    mysqli_query($conn, "INSERT INTO parametres (id, nom_magasin, adresse, telephone, taux_tva, devise, logo) VALUES
        (1, 'Sellio Market', '12 Avenue Mohammed V, Rabat', '0537000000', 20.00, 'DH', NULL)");

    // Produits (15) avec codes-barres
    mysqli_query($conn, "INSERT INTO produits (id, nom, code_barres, prix_achat, prix_vente, stock, seuil_alerte, date_peremption, image, categorie_id) VALUES
        (1, 'Eau minérale 1.5L', '100000000001', 3.00, 5.00, 45, 10, '2027-01-01', NULL, 1),
        (2, 'Jus d''orange 1L', '100000000002', 6.00, 9.00, 41, 8, '2026-12-01', NULL, 1),
        (3, 'Soda Cola 1L', '100000000003', 5.00, 8.00, 41, 8, '2026-11-15', NULL, 1),
        (4, 'Lait UHT 1L', '100000000004', 7.00, 10.00, 44, 10, '2026-08-20', NULL, 2),
        (5, 'Sucre 1kg', '100000000005', 8.00, 11.00, 41, 10, '2028-01-01', NULL, 2),
        (6, 'Farine 1kg', '100000000006', 4.00, 6.00, 41, 10, '2027-06-01', NULL, 2),
        (7, 'Riz 1kg', '100000000007', 9.00, 13.00, 44, 10, '2028-03-01', NULL, 2),
        (8, 'Huile 1L', '100000000008', 14.00, 19.00, 41, 6, '2027-05-01', NULL, 2),
        (9, 'Savon', '100000000009', 3.00, 5.00, 41, 10, NULL, NULL, 3),
        (10, 'Shampoing', '100000000010', 18.00, 25.00, 44, 5, '2028-01-01', NULL, 3),
        (11, 'Dentifrice', '100000000011', 10.00, 15.00, 42, 6, '2027-09-01', NULL, 3),
        (12, 'Biscuits', '100000000012', 6.00, 9.00, 44, 8, '2026-10-01', NULL, 4),
        (13, 'Chips', '100000000013', 4.00, 7.00, 46, 8, '2026-09-15', NULL, 4),
        (14, 'Chocolat', '100000000014', 7.00, 11.00, 44, 8, '2026-12-20', NULL, 4),
        (15, 'Yaourt pack', '100000000015', 8.00, 12.00, 44, 6, '2026-05-20', NULL, 2)");

    // Approvisionnements initiaux
    mysqli_query($conn, "INSERT INTO approvisionnements (id, produit_id, fournisseur_id, gestionnaire_id, quantite, prix_achat, date_appro) VALUES
        (1,1,1,2,50,3.00,'2026-04-10 10:00:00'),
        (2,2,1,2,50,6.00,'2026-04-10 10:05:00'),
        (3,3,1,2,50,5.00,'2026-04-10 10:10:00'),
        (4,4,2,2,50,7.00,'2026-04-10 10:15:00'),
        (5,5,2,2,50,8.00,'2026-04-10 10:20:00'),
        (6,6,2,2,50,4.00,'2026-04-10 10:25:00'),
        (7,7,2,2,50,9.00,'2026-04-10 10:30:00'),
        (8,8,2,2,50,14.00,'2026-04-10 10:35:00'),
        (9,9,1,2,50,3.00,'2026-04-10 10:40:00'),
        (10,10,1,2,50,18.00,'2026-04-10 10:45:00'),
        (11,11,1,2,50,10.00,'2026-04-10 10:50:00'),
        (12,12,1,2,50,6.00,'2026-04-10 10:55:00'),
        (13,13,1,2,50,4.00,'2026-04-10 11:00:00'),
        (14,14,1,2,50,7.00,'2026-04-10 11:05:00'),
        (15,15,2,2,50,8.00,'2026-04-10 11:10:00')");

    // Mouvements d'entrée initiaux
    mysqli_query($conn, "INSERT INTO mouvements_stock (id, produit_id, type, quantite, motif, date_mouvement) VALUES
        (1,1,'entree',50,'Approvisionnement initial','2026-04-10 10:00:00'),
        (2,2,'entree',50,'Approvisionnement initial','2026-04-10 10:05:00'),
        (3,3,'entree',50,'Approvisionnement initial','2026-04-10 10:10:00'),
        (4,4,'entree',50,'Approvisionnement initial','2026-04-10 10:15:00'),
        (5,5,'entree',50,'Approvisionnement initial','2026-04-10 10:20:00'),
        (6,6,'entree',50,'Approvisionnement initial','2026-04-10 10:25:00'),
        (7,7,'entree',50,'Approvisionnement initial','2026-04-10 10:30:00'),
        (8,8,'entree',50,'Approvisionnement initial','2026-04-10 10:35:00'),
        (9,9,'entree',50,'Approvisionnement initial','2026-04-10 10:40:00'),
        (10,10,'entree',50,'Approvisionnement initial','2026-04-10 10:45:00'),
        (11,11,'entree',50,'Approvisionnement initial','2026-04-10 10:50:00'),
        (12,12,'entree',50,'Approvisionnement initial','2026-04-10 10:55:00'),
        (13,13,'entree',50,'Approvisionnement initial','2026-04-10 11:00:00'),
        (14,14,'entree',50,'Approvisionnement initial','2026-04-10 11:05:00'),
        (15,15,'entree',50,'Approvisionnement initial','2026-04-10 11:10:00')");

    // Caisse
    mysqli_query($conn, "INSERT INTO caisses (id, caissier_id, date_ouverture, date_fermeture, fond_initial, total_encaisse, ecart) VALUES
        (1, 3, '2026-04-27 08:30:00', NULL, 200.00, 0.00, 0.00)");

    // Carte fidélité du client demo
    mysqli_query($conn, "INSERT INTO cartes_fidelite (id, client_id, code_carte, points, niveau) VALUES
        (1, 4, 'FID000000001', 120, 'Bronze')");

    // 40 ventes de test sur 14 jours + lignes + paiements + mouvements de sortie
    $ventes = array(
        array(1,'2026-04-27 19:07:00',30.00,0.00,1,3,'NULL'),
        array(2,'2026-04-28 20:14:00',90.00,0.00,1,3,'NULL'),
        array(3,'2026-04-29 21:21:00',18.00,0.00,1,3,'NULL'),
        array(4,'2026-04-30 22:28:00',77.00,0.00,1,3,4),
        array(5,'2026-05-01 23:35:00',53.00,5.00,1,3,'NULL'),
        array(6,'2026-05-03 00:42:00',5.00,0.00,1,3,'NULL'),
        array(7,'2026-05-04 01:49:00',82.00,0.00,1,3,'NULL'),
        array(8,'2026-05-05 02:56:00',107.00,0.00,1,3,4),
        array(9,'2026-05-05 18:03:00',11.00,0.00,1,3,'NULL'),
        array(10,'2026-05-06 19:10:00',63.00,5.00,1,3,'NULL'),
        array(11,'2026-05-07 20:17:00',70.00,0.00,1,3,'NULL'),
        array(12,'2026-05-08 21:24:00',28.00,0.00,1,3,4),
        array(13,'2026-05-09 22:31:00',88.00,0.00,1,3,'NULL'),
        array(14,'2026-05-10 23:38:00',79.00,0.00,1,3,'NULL'),
        array(15,'2026-04-28 00:45:00',9.00,5.00,1,3,'NULL'),
        array(16,'2026-04-29 01:52:00',30.00,0.00,1,3,4),
        array(17,'2026-04-30 02:59:00',90.00,0.00,1,3,'NULL'),
        array(18,'2026-04-30 18:06:00',18.00,0.00,1,3,'NULL'),
        array(19,'2026-05-01 19:13:00',77.00,0.00,1,3,'NULL'),
        array(20,'2026-05-02 20:20:00',53.00,5.00,1,3,4),
        array(21,'2026-05-03 21:27:00',5.00,0.00,1,3,'NULL'),
        array(22,'2026-05-04 22:34:00',82.00,0.00,1,3,'NULL'),
        array(23,'2026-05-05 23:41:00',107.00,0.00,1,3,'NULL'),
        array(24,'2026-05-07 00:48:00',11.00,0.00,1,3,4),
        array(25,'2026-05-08 01:55:00',63.00,5.00,1,3,'NULL'),
        array(26,'2026-05-09 02:02:00',70.00,0.00,1,3,'NULL'),
        array(27,'2026-05-09 18:09:00',28.00,0.00,1,3,'NULL'),
        array(28,'2026-05-10 19:16:00',88.00,0.00,1,3,4),
        array(29,'2026-04-27 20:23:00',79.00,0.00,1,3,'NULL'),
        array(30,'2026-04-28 21:30:00',9.00,5.00,1,3,'NULL'),
        array(31,'2026-04-29 22:37:00',30.00,0.00,1,3,'NULL'),
        array(32,'2026-04-30 23:44:00',90.00,0.00,1,3,4),
        array(33,'2026-05-02 00:51:00',18.00,0.00,1,3,'NULL'),
        array(34,'2026-05-03 01:58:00',77.00,0.00,1,3,'NULL'),
        array(35,'2026-05-04 02:05:00',53.00,5.00,1,3,'NULL'),
        array(36,'2026-05-04 18:12:00',5.00,0.00,1,3,4),
        array(37,'2026-05-05 19:19:00',82.00,0.00,1,3,'NULL'),
        array(38,'2026-05-06 20:26:00',107.00,0.00,1,3,'NULL'),
        array(39,'2026-05-07 21:33:00',11.00,0.00,1,3,'NULL'),
        array(40,'2026-05-08 22:40:00',63.00,5.00,1,3,4)
    );

    foreach ($ventes as $v) {
        $id = intval($v[0]);
        $dateV = $v[1];
        $total = $v[2];
        $remise = $v[3];
        $caisseId = intval($v[4]);
        $caissierId = intval($v[5]);
        $clientId = $v[6] === 'NULL' ? "NULL" : intval($v[6]);
        mysqli_query($conn, "INSERT INTO ventes (id,date_vente,total,remise,caisse_id,caissier_id,client_id) VALUES ($id,'$dateV',$total,$remise,$caisseId,$caissierId,$clientId)");
    }

    // Lignes de vente, paiements et mouvements de sortie
    $lignes = array(
        array(1,1,1,1,5.00),array(2,1,2,2,9.00),array(3,1,3,1,8.00),
        array(4,2,2,1,9.00),array(5,2,3,2,8.00),array(6,2,4,1,10.00),array(7,2,5,2,11.00),array(8,2,6,1,6.00),array(9,2,7,2,13.00),
        array(10,3,3,1,8.00),array(11,3,4,1,10.00),
        array(12,4,4,1,10.00),array(13,4,5,2,11.00),array(14,4,6,1,6.00),array(15,4,7,2,13.00),array(16,4,8,1,19.00),
        array(17,5,5,1,11.00),array(18,5,6,2,6.00),array(19,5,7,1,13.00),array(20,5,8,2,19.00),
        array(21,6,6,1,6.00),
        array(22,7,7,1,13.00),array(23,7,8,2,19.00),array(24,7,9,1,5.00),array(25,7,10,2,25.00),
        array(26,8,8,1,19.00),array(27,8,9,2,5.00),array(28,8,10,1,25.00),array(29,8,11,2,15.00),array(30,8,12,1,9.00),array(31,8,13,2,7.00),
        array(32,9,9,1,5.00),array(33,9,10,1,25.00),
        array(34,10,10,1,25.00),array(35,10,11,2,15.00),array(36,10,12,1,9.00),
        array(37,11,11,1,15.00),array(38,11,12,2,9.00),array(39,11,13,1,7.00),array(40,11,14,2,11.00),array(41,11,15,1,12.00),
        array(42,12,12,1,9.00),array(43,12,13,2,7.00),array(44,12,14,1,11.00),
        array(45,13,13,1,7.00),array(46,13,14,2,11.00),array(47,13,15,1,12.00),array(48,13,1,2,5.00),array(49,13,2,1,9.00),array(50,13,3,2,8.00),
        array(51,14,14,1,11.00),array(52,14,15,2,12.00),array(53,14,1,1,5.00),array(54,14,2,2,9.00),array(55,14,3,1,8.00),array(56,14,4,2,10.00),
        array(57,15,15,1,12.00),array(58,15,1,1,5.00),
        array(59,16,1,1,5.00),array(60,16,2,2,9.00),array(61,16,3,1,8.00),
        array(62,17,2,1,9.00),array(63,17,3,2,8.00),array(64,17,4,1,10.00),array(65,17,5,2,11.00),array(66,17,6,1,6.00),array(67,17,7,2,13.00),
        array(68,18,3,1,8.00),array(69,18,4,1,10.00),
        array(70,19,4,1,10.00),array(71,19,5,2,11.00),array(72,19,6,1,6.00),array(73,19,7,2,13.00),array(74,19,8,1,19.00),
        array(75,20,5,1,11.00),array(76,20,6,2,6.00),array(77,20,7,1,13.00),array(78,20,8,2,19.00),
        array(79,21,6,1,6.00),
        array(80,22,7,1,13.00),array(81,22,8,2,19.00),array(82,22,9,1,5.00),array(83,22,10,2,25.00),
        array(84,23,8,1,19.00),array(85,23,9,2,5.00),array(86,23,10,1,25.00),array(87,23,11,2,15.00),array(88,23,12,1,9.00),array(89,23,13,2,7.00),
        array(90,24,9,1,5.00),array(91,24,10,1,25.00),
        array(92,25,10,1,25.00),array(93,25,11,2,15.00),array(94,25,12,1,9.00),
        array(95,26,11,1,15.00),array(96,26,12,2,9.00),array(97,26,13,1,7.00),array(98,26,14,2,11.00),array(99,26,15,1,12.00),
        array(100,27,12,1,9.00),array(101,27,13,2,7.00),array(102,27,14,1,11.00),
        array(103,28,13,1,7.00),array(104,28,14,2,11.00),array(105,28,15,1,12.00),array(106,28,1,2,5.00),array(107,28,2,1,9.00),array(108,28,3,2,8.00),
        array(109,29,14,1,11.00),array(110,29,15,2,12.00),array(111,29,1,1,5.00),array(112,29,2,2,9.00),array(113,29,3,1,8.00),array(114,29,4,2,10.00),
        array(115,30,15,1,12.00),array(116,30,1,1,5.00),
        array(117,31,1,1,5.00),array(118,31,2,2,9.00),array(119,31,3,1,8.00),
        array(120,32,2,1,9.00),array(121,32,3,2,8.00),array(122,32,4,1,10.00),array(123,32,5,2,11.00),array(124,32,6,1,6.00),array(125,32,7,2,13.00),
        array(126,33,3,1,8.00),array(127,33,4,1,10.00),
        array(128,34,4,1,10.00),array(129,34,5,2,11.00),array(130,34,6,1,6.00),array(131,34,7,2,13.00),array(132,34,8,1,19.00),
        array(133,35,5,1,11.00),array(134,35,6,2,6.00),array(135,35,7,1,13.00),array(136,35,8,2,19.00),
        array(137,36,6,1,6.00),
        array(138,37,7,1,13.00),array(139,37,8,2,19.00),array(140,37,9,1,5.00),array(141,37,10,2,25.00),
        array(142,38,8,1,19.00),array(143,38,9,2,5.00),array(144,38,10,1,25.00),array(145,38,11,2,15.00),array(146,38,12,1,9.00),array(147,38,13,2,7.00),
        array(148,39,9,1,5.00),array(149,39,10,1,25.00),
        array(150,40,10,1,25.00),array(151,40,11,2,15.00),array(152,40,12,1,9.00)
    );

    foreach ($lignes as $l) {
        $lid = intval($l[0]); $vid = intval($l[1]); $pid = intval($l[2]); $q = intval($l[3]); $pu = $l[4];
        mysqli_query($conn, "INSERT INTO lignes_vente (id,vente_id,produit_id,quantite,prix_unitaire) VALUES ($lid,$vid,$pid,$q,$pu)");
    }

    // Paiements
    foreach ($ventes as $v) {
        $id = intval($v[0]);
        $total = floatval($v[2]);
        $mode = ($id % 3 == 0) ? 'carte' : 'especes';
        $montantRecu = ($mode == 'especes') ? (ceil($total / 10) * 10) : $total;
        if ($montantRecu < $total) $montantRecu = $total;
        $monnaie = $montantRecu - $total;
        mysqli_query($conn, "INSERT INTO paiements (id,vente_id,mode,montant_recu,monnaie_rendue) VALUES ($id,$id,'$mode',$montantRecu,$monnaie)");
    }

    // Mouvements de sortie liés aux ventes
    $mvtId = 16;
    foreach ($lignes as $l) {
        $vid = intval($l[1]);
        $pid = intval($l[2]);
        $q = intval($l[3]);
        // retrouver la date de la vente
        $dateMvt = $ventes[$vid-1][1];
        mysqli_query($conn, "INSERT INTO mouvements_stock (id,produit_id,type,quantite,motif,date_mouvement) VALUES ($mvtId,$pid,'sortie',$q,'Vente #$vid','$dateMvt')");
        $mvtId++;
    }

    echo "<h2>Base de données sellio_db créée avec succès.</h2>";
    echo "<p>Tables créées + données de test insérées.</p>";
    echo "<p>Comptes : admin@sellio.ma / Admin@123 | stock@sellio.ma / Stock@123 | caissier@sellio.ma / Caissier@123 | client@sellio.ma / Client@123</p>";
} else {
    echo "<h2>La base sellio_db existe déjà (données déjà présentes).</h2>";
}

echo "<p><a href='index.php'>Aller à la connexion</a></p>";
?>
