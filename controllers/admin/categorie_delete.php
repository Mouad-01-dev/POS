<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Categorie.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_GET['idDeleted'])) {
    $id = intval($_GET['idDeleted']);
    Categorie::deleteCategorie('categories', $conn, $id);
    if (Categorie::$successMsg != "") {
        ajouterJournal($conn, 'Suppression cat?gorie', 'Cat?gorie ID ' . $id . ' supprim?e');
        header("Location: categorie_read.php");
        exit;
    } else {
        // message d'erreur en session simple
        $_SESSION['flash_error'] = Categorie::$errorMsg;
        header("Location: categorie_read.php");
        exit;
    }
}

header("Location: categorie_read.php");
exit;
?>
