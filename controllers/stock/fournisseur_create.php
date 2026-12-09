<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Fournisseur.php');

$errorMesage = ""; $successMesage = ""; $nomValue=""; $telephoneValue=""; $adresseValue="";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom"]);
    $telephoneValue = trim($_POST["telephone"]);
    $adresseValue = trim($_POST["adresse"]);

    if (empty($nomValue)) {
        $errorMesage = "All fields must be filled out!";
    } else {
        $f = new Fournisseur($nomValue, $telephoneValue, $adresseValue);
        $f->insertFournisseur('fournisseurs', $conn);
        $successMesage = Fournisseur::$successMsg; $errorMesage = Fournisseur::$errorMsg;
        if ($successMesage != "") { ajouterJournal($conn,'Ajout fournisseur','Fournisseur : '.$nomValue); $nomValue=""; $telephoneValue=""; $adresseValue=""; }
    }
}
include('../../views/stock/fournisseur_form.php');
?>
