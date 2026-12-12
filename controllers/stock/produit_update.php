<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Produit.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$codeBarresValue = "";
$prixAchatValue = "";
$prixVenteValue = "";
$stockValue = "";
$seuilAlerteValue = "";
$datePeremptionValue = "";
$imageValue = "";
$categorieIdValue = "";
$id = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$categories = array();
$resCat = mysqli_query($conn, "SELECT * FROM categories ORDER BY nom");
if ($resCat) { while ($c = mysqli_fetch_assoc($resCat)) { $categories[] = $c; } }

if (isset($_GET['idUpdated'])) {
    $id = intval($_GET['idUpdated']);
    $p = Produit::selectProduitById('produits', $conn, $id);
    if ($p != null) {
        $nomValue = $p['nom'];
        $codeBarresValue = $p['code_barres'];
        $prixAchatValue = $p['prix_achat'];
        $prixVenteValue = $p['prix_vente'];
        $stockValue = $p['stock'];
        $seuilAlerteValue = $p['seuil_alerte'];
        $datePeremptionValue = $p['date_peremption'];
        $imageValue = $p['image'];
        $categorieIdValue = $p['categorie_id'];
    }
}

if (isset($_POST["submit"])) {
    $id = intval($_POST["id"]);
    $nomValue = trim($_POST["nom"]);
    $codeBarresValue = trim($_POST["code_barres"]);
    $prixAchatValue = $_POST["prix_achat"];
    $prixVenteValue = $_POST["prix_vente"];
    $stockValue = $_POST["stock"];
    $seuilAlerteValue = $_POST["seuil_alerte"];
    $datePeremptionValue = $_POST["date_peremption"];
    $categorieIdValue = $_POST["categorie_id"];

    // garder image existante
    $ancien = Produit::selectProduitById('produits', $conn, $id);
    $imageValue = $ancien ? $ancien['image'] : '';

    if (empty($nomValue) || empty($codeBarresValue) || $prixAchatValue === "" || $prixVenteValue === "" || $stockValue === "" || empty($categorieIdValue)) {
        $errorMesage = "All fields must be filled out!";
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $tmp = $_FILES['image']['tmp_name'];
            $taille = getimagesize($tmp);
            if ($taille !== false) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $nomFichier = 'produit_' . time() . '.' . $ext;
                $dest = '../../assets/uploads/' . $nomFichier;
                if (move_uploaded_file($tmp, $dest)) {
                    $imageValue = 'assets/uploads/' . $nomFichier;
                }
            } else {
                $errorMesage = "Image invalide.";
            }
        }

        if ($errorMesage == "") {
            $produit = new Produit($nomValue, $codeBarresValue, $prixAchatValue, $prixVenteValue, $stockValue, $seuilAlerteValue, $datePeremptionValue, $imageValue, $categorieIdValue);
            Produit::updateProduit($produit, 'produits', $conn, $id);
            $successMesage = Produit::$successMsg;
            $errorMesage = Produit::$errorMsg;
            ajouterJournal($conn, 'Modification produit', 'Produit ID ' . $id . ' modifié');
        }
    }
}

include('../../views/stock/produit_form.php');
?>
