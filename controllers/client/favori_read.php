<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/Favori.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$favoris = Favori::selectByClient($conn, $_SESSION['user_id']);
include('../../views/client/favoris.php');
?>
