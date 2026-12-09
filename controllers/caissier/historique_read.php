<?php
$roleAutorise = 'caissier';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Vente.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$ventes = Vente::selectVentesByCaissier($conn, $_SESSION['user_id']);
include('../../views/caissier/historique.php');
?>
