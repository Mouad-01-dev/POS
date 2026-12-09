<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Categorie.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$descriptionValue = "";
$id = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_GET['idUpdated'])) {
    $id = intval($_GET['idUpdated']);
    $cat = Categorie::selectCategorieById('categories', $conn, $id);
    if ($cat != null) {
        $nomValue = $cat['nom'];
        $descriptionValue = $cat['description'];
    }
}

if (isset($_POST["submit"])) {
    $id = intval($_POST["id"]);
    $nomValue = trim($_POST["nom"]);
    $descriptionValue = trim($_POST["description"]);

    if (empty($nomValue)) {
        $errorMesage = "All fields must be filled out!";
    } else {
        $catObj = new Categorie($nomValue, $descriptionValue);
        Categorie::updateCategorie($catObj, 'categories', $conn, $id);
        $successMesage = Categorie::$successMsg;
        $errorMesage = Categorie::$errorMsg;
        if ($successMesage != "") {
            ajouterJournal($conn, 'Modification cat?gorie', 'Cat?gorie ID ' . $id . ' modifi?e');
        }
    }
}

include('../../views/admin/categorie_form.php');
?>
