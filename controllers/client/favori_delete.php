<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/Favori.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
if (isset($_GET['produit_id'])) {
    Favori::supprimer($conn, $_SESSION['user_id'], intval($_GET['produit_id']));
}
header('Location: favori_read.php');
exit;
?>
