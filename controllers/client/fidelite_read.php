<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/CarteFidelite.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$clientId = intval($_SESSION['user_id']);
$carte = CarteFidelite::selectByClient($conn, $clientId);

$nbAchats = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS nb FROM ventes WHERE client_id=$clientId");
if ($res && ($row = mysqli_fetch_assoc($res))) { $nbAchats = intval($row['nb']); }

$derniereVente = null;
$res = mysqli_query($conn, "SELECT v.*, p.mode FROM ventes v LEFT JOIN paiements p ON p.vente_id=v.id WHERE v.client_id=$clientId ORDER BY v.date_vente DESC LIMIT 1");
if ($res && ($row = mysqli_fetch_assoc($res))) { $derniereVente = $row; }

$tampons = $nbAchats % 10;
if ($nbAchats > 0 && $tampons === 0) { $tampons = 10; }
include('../../views/client/fidelite.php');
?>
