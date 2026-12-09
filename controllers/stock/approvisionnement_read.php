<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Approvisionnement.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$approvisionnements = Approvisionnement::selectAllApprovisionnements($conn);
include('../../views/stock/approvisionnements.php');
?>
