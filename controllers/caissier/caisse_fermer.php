<?php
$roleAutorise = 'caissier';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Caisse.php');

$errorMesage = ""; $successMesage = ""; $montantReelValue = "";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$caisseOuverte = Caisse::getCaisseOuverte($conn, $_SESSION['user_id']);
$totalVentes = 0;
if ($caisseOuverte) {
    $cid = intval($caisseOuverte['id']);
    $res = mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as t FROM ventes WHERE caisse_id=$cid");
    $row = mysqli_fetch_assoc($res);
    $totalVentes = $row ? floatval($row['t']) : 0;
}

if (isset($_POST['submit'])) {
    $montantReelValue = $_POST['montant_reel'];
    if (!$caisseOuverte) { $errorMesage = "Aucune caisse ouverte."; }
    else if ($montantReelValue === "") { $errorMesage = "Montant requis."; }
    else {
        Caisse::fermerCaisse($conn, $caisseOuverte['id'], $montantReelValue);
        $successMesage = Caisse::$successMsg; $errorMesage = Caisse::$errorMsg;
        if ($successMesage != "") { ajouterJournal($conn, 'Fermeture caisse', 'Caisse #' . $caisseOuverte['id']); $caisseOuverte = null; }
    }
}
include('../../views/caissier/caisse_fermer.php');
?>
