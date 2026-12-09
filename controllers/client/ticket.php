<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Ticket.php');
include('../../models/caissier/LigneVente.php');
include('../../models/caissier/Paiement.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$venteId = isset($_GET['vente_id']) ? intval($_GET['vente_id']) : 0;
$vente = Ticket::getVenteComplete($conn, $venteId);
// s?curit?: v?rifier que la vente appartient au client
if (!$vente || intval($vente['client_id']) != intval($_SESSION['user_id'])) { echo "Ticket introuvable."; exit; }
$lignes = LigneVente::selectByVente($conn, $venteId);
$paiement = Paiement::selectByVente($conn, $venteId);

include('../../views/caissier/ticket.php'); // r?utilise le template ticket
?>
