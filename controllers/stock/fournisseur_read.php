<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Fournisseur.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$fournisseurs = Fournisseur::selectAllFournisseurs('fournisseurs', $conn);
include('../../views/stock/fournisseurs.php');
?>
