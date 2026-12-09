<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/CarteFidelite.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$carte = CarteFidelite::selectByClient($conn, $_SESSION['user_id']);
include('../../views/client/fidelite.php');
?>
