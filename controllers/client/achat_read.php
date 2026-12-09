<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
$clientId = intval($_SESSION['user_id']);
$sql = "SELECT v.*, p.mode, p.montant_recu, p.monnaie_rendue FROM ventes v LEFT JOIN paiements p ON p.vente_id=v.id WHERE v.client_id=$clientId ORDER BY v.date_vente DESC";
$res = mysqli_query($conn, $sql);
$ventes = array(); if($res){ while($row=mysqli_fetch_assoc($res)){ $ventes[]=$row; } }
include('../../views/client/achats.php');
?>
