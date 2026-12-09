<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Etiquette.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$produits = Etiquette::selectProduitsPourEtiquettes($conn);
include('../../views/stock/etiquettes.php');
?>
