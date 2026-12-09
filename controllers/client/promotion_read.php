<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/Promotion.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$promotions = Promotion::selectActives($conn);
include('../../views/client/promotions.php');
?>
