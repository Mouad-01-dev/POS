<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Produit.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_GET['idDeleted'])) {
    $id = intval($_GET['idDeleted']);
    Produit::deleteProduit('produits', $conn, $id);
    ajouterJournal($conn, 'Suppression produit', 'Produit ID ' . $id . ' supprim?');
}

header("Location: produit_read.php");
exit;
?>
