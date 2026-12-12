<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Statistique.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$ventesJour = Statistique::ventesDuJour($conn);
$caMois = Statistique::chiffreAffaireMois($conn);
$beneficeMois = Statistique::beneficeMois($conn);
$panierMoyen = Statistique::panierMoyen($conn);
$topProduits = Statistique::topProduits($conn, 10);
$ventes7 = Statistique::ventes7Jours($conn);
$ventesParCaissier = Statistique::ventesParCaissier($conn);

// Données graphique
$jours = array();
$totaux = array();
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i day"));
    $jours[] = $date;
    $totaux[$date] = 0;
}
foreach ($ventes7 as $v) {
    $totaux[$v['jour']] = floatval($v['total']);
}
$maxTotal = 0;
foreach ($totaux as $t) { if ($t > $maxTotal) { $maxTotal = $t; } }

include('../../views/admin/statistiques.php');
?>
