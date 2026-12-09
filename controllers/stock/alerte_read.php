<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Produit.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$ruptures = Produit::selectProduitsAlerte($conn);
$peremptions = Produit::selectProduitsPeremption($conn);
include('../../views/stock/alertes.php');
?>
