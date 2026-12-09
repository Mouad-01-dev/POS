<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Inventaire.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$inventaires = Inventaire::selectAllInventaires($conn);
include('../../views/stock/inventaires.php');
?>
