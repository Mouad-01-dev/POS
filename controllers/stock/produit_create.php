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
$seuilAlerteValue = "5";
$datePeremptionValue = "";
$imageValue = "";
$categorieIdValue = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Charger les catégories
$categories = array();
$resCat = mysqli_query($conn, "SELECT * FROM categories ORDER BY nom");
if ($resCat) { while ($c = mysqli_fetch_assoc($resCat)) { $categories[] = $c; } }

// Générer un code-barres par défaut
if (empty($codeBarresValue)) {
    $codeBarresValue = Produit::genererCodeBarres($conn);
}

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom"]);
    $codeBarresValue = trim($_POST["code_barres"]);
    $prixAchatValue = $_POST["prix_achat"];
    $prixVenteValue = $_POST["prix_vente"];
    $stockValue = $_POST["stock"];
    $seuilAlerteValue = $_POST["seuil_alerte"];
    $datePeremptionValue = $_POST["date_peremption"];
    $categorieIdValue = $_POST["categorie_id"];
    $imageValue = "";

    if (empty($nomValue) || empty($codeBarresValue) || $prixAchatValue === "" || $prixVenteValue === "" || $stockValue === "" || empty($categorieIdValue)) {
        $errorMesage = "All fields must be filled out!";
    } else {
        // Upload image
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
            $newId = $produit->insertProduit('produits', $conn);
            $successMesage = Produit::$successMsg;
            $errorMesage = Produit::$errorMsg;

            // Si stock initial > 0, créer un mouvement d'entrée
            if ($newId > 0 && intval($stockValue) > 0) {
                $pid = intval($newId);
                $qte = intval($stockValue);
                $motif = mysqli_real_escape_string($conn, "Stock initial");
                mysqli_query($conn, "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, date_mouvement) VALUES ($pid, 'entree', $qte, '$motif', NOW())");
            }

            if ($successMesage != "") {
                ajouterJournal($conn, 'Ajout produit', 'Produit : ' . $nomValue . ' (' . $codeBarresValue . ')');
                $nomValue = ""; $prixAchatValue = ""; $prixVenteValue = ""; $stockValue = ""; $datePeremptionValue = ""; $imageValue = "";
                $codeBarresValue = Produit::genererCodeBarres($conn);
            }
        }
    }
}

include('../../views/stock/produit_form.php');
?>
