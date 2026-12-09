<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Vente.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$vente = null;
$lignes = array();
$paiement = null;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $vente = Vente::selectVenteById($conn, $id);
    $lignes = Vente::selectLignesByVente($conn, $id);
    $paiement = Vente::selectPaiementByVente($conn, $id);
}

include('../../views/admin/vente_detail.php');
?>
