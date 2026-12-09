<?php
$roleAutorise = 'caissier';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Caisse.php');

$errorMesage = ""; $successMesage = ""; $fondValue = "";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$caisseOuverte = Caisse::getCaisseOuverte($conn, $_SESSION['user_id']);

if (isset($_POST['submit'])) {
    $fondValue = $_POST['fond_initial'];
    if ($fondValue === "" || floatval($fondValue) < 0) { $errorMesage = "Montant invalide."; }
    else {
        Caisse::ouvrirCaisse($conn, $_SESSION['user_id'], $fondValue);
        $successMesage = Caisse::$successMsg; $errorMesage = Caisse::$errorMsg;
        if ($successMesage != "") { ajouterJournal($conn, 'Ouverture caisse', 'Fond initial: ' . $fondValue . ' DH'); $caisseOuverte = Caisse::getCaisseOuverte($conn, $_SESSION['user_id']); }
    }
}
include('../../views/caissier/caisse_ouvrir.php');
?>
