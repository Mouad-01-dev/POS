<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Inventaire.php');

$errorMesage = ""; $successMesage = "";
$produitIdValue = ""; $stockReelValue = ""; $stockTheoriqueAffiche = "";

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$produits = array(); $r = mysqli_query($conn, "SELECT id, nom, code_barres, stock FROM produits ORDER BY nom"); if($r){ while($row=mysqli_fetch_assoc($r)){ $produits[]=$row; } }

// Si scan / s?lection produit (GET)
if (isset($_GET['produit_id'])) {
    $produitIdValue = intval($_GET['produit_id']);
    foreach ($produits as $p) { if (intval($p['id']) == $produitIdValue) { $stockTheoriqueAffiche = $p['stock']; } }
}

if (isset($_POST["submit"])) {
    $produitIdValue = $_POST["produit_id"];
    $stockReelValue = $_POST["stock_reel"];

    if (empty($produitIdValue) || $stockReelValue === "") {
        $errorMesage = "All fields must be filled out!";
    } else {
        // R?cup?rer stock th?orique actuel
        $pid = intval($produitIdValue);
        $resP = mysqli_query($conn, "SELECT stock FROM produits WHERE id=$pid");
        $pRow = mysqli_fetch_assoc($resP);
        if ($pRow) {
            $stockTheorique = intval($pRow['stock']);
            $inv = new Inventaire($pid, $_SESSION['user_id'], $stockTheorique, intval($stockReelValue));
            $inv->insertInventaire($conn);
            $successMesage = Inventaire::$successMsg;
            $errorMesage = Inventaire::$errorMsg;
            if ($successMesage != "") {
                ajouterJournal($conn, 'Inventaire', 'Produit ID ' . $pid . ' stock r?el=' . intval($stockReelValue));
                $stockReelValue = "";
            }
        } else {
            $errorMesage = "Produit introuvable.";
        }
    }
}

include('../../views/stock/inventaire_form.php');
?>
