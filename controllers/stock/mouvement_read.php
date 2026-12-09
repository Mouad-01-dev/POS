<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/MouvementStock.php');
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$mouvements = MouvementStock::selectAllMouvements($conn);
include('../../views/stock/mouvements.php');
?>
