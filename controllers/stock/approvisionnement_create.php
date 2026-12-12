<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Approvisionnement.php');

$errorMesage = ""; $successMesage = "";
$produitIdValue = ""; $fournisseurIdValue = ""; $quantiteValue = ""; $prixAchatValue = "";

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$produits = array(); $r = mysqli_query($conn, "SELECT id, nom, code_barres FROM produits ORDER BY nom"); if($r){ while($row=mysqli_fetch_assoc($r)){ $produits[]=$row; } }
$fournisseurs = array(); $r2 = mysqli_query($conn, "SELECT id, nom FROM fournisseurs ORDER BY nom"); if($r2){ while($row=mysqli_fetch_assoc($r2)){ $fournisseurs[]=$row; } }

if (isset($_POST["submit"])) {
    $produitIdValue = $_POST["produit_id"];
    $fournisseurIdValue = $_POST["fournisseur_id"];
    $quantiteValue = $_POST["quantite"];
    $prixAchatValue = $_POST["prix_achat"];

    if (empty($produitIdValue) || empty($fournisseurIdValue) || empty($quantiteValue) || $prixAchatValue === "") {
        $errorMesage = "All fields must be filled out!";
    } else if (intval($quantiteValue) <= 0) {
        $errorMesage = "La quantité doit ?tre supérieure ? 0.";
    } else {
        $app = new Approvisionnement($produitIdValue, $fournisseurIdValue, $_SESSION['user_id'], $quantiteValue, $prixAchatValue);
        $app->insertApprovisionnement($conn);
        $successMesage = Approvisionnement::$successMsg;
        $errorMesage = Approvisionnement::$errorMsg;
        if ($successMesage != "") {
            ajouterJournal($conn, 'Approvisionnement', 'Produit ID ' . intval($produitIdValue) . ' + ' . intval($quantiteValue));
            $quantiteValue = ""; $prixAchatValue = "";
        }
    }
}
include('../../views/stock/approvisionnement_form.php');
?>
