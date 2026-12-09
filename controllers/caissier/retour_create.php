<?php
$roleAutorise = 'caissier';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Retour.php');

$errorMesage = ""; $successMesage = ""; $venteIdValue = ""; $motifValue = "";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

if (isset($_POST['submit'])) {
    $venteIdValue = $_POST['vente_id'];
    $motifValue = trim($_POST['motif']);
    if (empty($venteIdValue) || empty($motifValue)) { $errorMesage = "All fields must be filled out!"; }
    else {
        Retour::enregistrerRetour($conn, $venteIdValue, $motifValue);
        $successMesage = Retour::$successMsg; $errorMesage = Retour::$errorMsg;
        if ($successMesage != "") { ajouterJournal($conn, 'Retour vente', 'Vente #' . intval($venteIdValue)); $venteIdValue=''; $motifValue=''; }
    }
}
include('../../views/caissier/retour_form.php');
?>
