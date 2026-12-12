<?php
// controllers/admin/dashboard.php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Statistique.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Récupérer les indicateurs
$ventesJour = Statistique::ventesDuJour($conn);
$caMois = Statistique::chiffreAffaireMois($conn);
$beneficeMois = Statistique::beneficeMois($conn);
$panierMoyen = Statistique::panierMoyen($conn);
$topProduits = Statistique::topProduits($conn, 5);
$ventes7 = Statistique::ventes7Jours($conn);
$ventesParCaissier = Statistique::ventesParCaissier($conn);
$totalProduits = Statistique::totalProduits($conn);
$totalClients = Statistique::totalClients($conn);

// Préparer les données pour le graphique (7 derniers jours)
$jours = array();
$totaux = array();
// On construit les 7 derniers jours pour avoir même les jours sans vente
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i day"));
    $jours[] = $date;
    $totaux[$date] = 0;
}
foreach ($ventes7 as $v) {
    $jour = $v['jour'];
    $totaux[$jour] = floatval($v['total']);
}
$maxTotal = 0;
foreach ($totaux as $t) {
    if ($t > $maxTotal) {
        $maxTotal = $t;
    }
}

include('../../views/admin/dashboard.php');
?>
