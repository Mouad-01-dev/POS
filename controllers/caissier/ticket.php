<?php
$roleAutorise = 'caissier';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Ticket.php');
include('../../models/caissier/LigneVente.php');
include('../../models/caissier/Paiement.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$venteId = isset($_GET['vente_id']) ? intval($_GET['vente_id']) : 0;
$vente = Ticket::getVenteComplete($conn, $venteId);
$lignes = LigneVente::selectByVente($conn, $venteId);
$paiement = Paiement::selectByVente($conn, $venteId);

if (!$vente) { echo "Vente introuvable."; exit; }
include('../../views/caissier/ticket.php');
?>
