<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/Avis.php');
include('../../models/client/Favori.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = mysqli_query($conn, "SELECT p.*, c.nom as categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id=c.id WHERE p.id=$id LIMIT 1");
$produit = $res ? mysqli_fetch_assoc($res) : null;
if (!$produit) { echo "Produit introuvable."; exit; }

$errorMesage = ""; $successMesage = "";

// Ajout avis
if (isset($_POST['submit_avis'])) {
    $note = isset($_POST['note']) ? intval($_POST['note']) : 0;
    $commentaire = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : '';
    if ($note < 1 || $note > 5 || $commentaire == '') { $errorMesage = "Note et commentaire requis."; }
    else {
        Avis::insertAvis($conn, $_SESSION['user_id'], $id, $note, $commentaire);
        $successMesage = Avis::$successMsg; $errorMesage = Avis::$errorMsg;
    }
}

// Favori toggle
if (isset($_POST['toggle_favori'])) {
    if (Favori::estFavori($conn, $_SESSION['user_id'], $id)) {
        Favori::supprimer($conn, $_SESSION['user_id'], $id);
        $successMesage = Favori::$successMsg;
    } else {
        Favori::ajouter($conn, $_SESSION['user_id'], $id);
        $successMesage = Favori::$successMsg; $errorMesage = Favori::$errorMsg;
    }
}

$avis = Avis::selectByProduit($conn, $id);
$estFavori = Favori::estFavori($conn, $_SESSION['user_id'], $id);

// moyenne note
$moy = 0; if (count($avis) > 0) { $s=0; foreach($avis as $a){ $s += intval($a['note']); } $moy = $s / count($avis); }

include('../../views/client/produit_detail.php');
?>
