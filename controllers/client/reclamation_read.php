<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/Reclamation.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$reclamations = Reclamation::selectByClient($conn, $_SESSION['user_id']);
include('../../views/client/reclamations.php');
?>
