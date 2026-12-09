<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Categorie.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$descriptionValue = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom"]);
    $descriptionValue = trim($_POST["description"]);

    if (empty($nomValue)) {
        $errorMesage = "All fields must be filled out!";
    } else {
        $cat = new Categorie($nomValue, $descriptionValue);
        $cat->insertCategorie('categories', $conn);
        $successMesage = Categorie::$successMsg;
        $errorMesage = Categorie::$errorMsg;
        if ($successMesage != "") {
            ajouterJournal($conn, 'Ajout cat?gorie', 'Cat?gorie : ' . $nomValue);
            $nomValue = "";
            $descriptionValue = "";
        }
    }
}

include('../../views/admin/categorie_form.php');
?>
