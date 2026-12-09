<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Vente.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Filtres
$dateDebut = isset($_GET['date_debut']) ? $_GET['date_debut'] : '';
$dateFin = isset($_GET['date_fin']) ? $_GET['date_fin'] : '';
$caissierId = isset($_GET['caissier_id']) ? intval($_GET['caissier_id']) : 0;

$ventes = Vente::selectAllVentes($conn, $dateDebut, $dateFin, $caissierId);

// Liste des caissiers pour le filtre
$caissiers = array();
$res = mysqli_query($conn, "SELECT id, nom FROM utilisateurs WHERE role='caissier' ORDER BY nom");
if ($res) { while ($r = mysqli_fetch_assoc($res)) { $caissiers[] = $r; } }

include('../../views/admin/ventes.php');
?>
