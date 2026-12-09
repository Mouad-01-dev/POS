<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Fournisseur.php');

$errorMesage = ""; $successMesage = ""; $nomValue=""; $telephoneValue=""; $adresseValue=""; $id="";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

if (isset($_GET['idUpdated'])) {
    $id = intval($_GET['idUpdated']);
    $f = Fournisseur::selectFournisseurById('fournisseurs', $conn, $id);
    if ($f != null) { $nomValue=$f['nom']; $telephoneValue=$f['telephone']; $adresseValue=$f['adresse']; }
}
if (isset($_POST["submit"])) {
    $id = intval($_POST["id"]);
    $nomValue = trim($_POST["nom"]); $telephoneValue = trim($_POST["telephone"]); $adresseValue = trim($_POST["adresse"]);
    if (empty($nomValue)) { $errorMesage = "All fields must be filled out!"; }
    else {
        $f = new Fournisseur($nomValue, $telephoneValue, $adresseValue);
        Fournisseur::updateFournisseur($f, 'fournisseurs', $conn, $id);
        $successMesage = Fournisseur::$successMsg; $errorMesage = Fournisseur::$errorMsg;
        ajouterJournal($conn,'Modification fournisseur','Fournisseur ID '.$id);
    }
}
include('../../views/stock/fournisseur_form.php');
?>
