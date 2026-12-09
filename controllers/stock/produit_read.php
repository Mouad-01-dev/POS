<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Produit.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$produits = Produit::selectAllProduits('produits', $conn);

include('../../views/stock/produits.php');
?>
