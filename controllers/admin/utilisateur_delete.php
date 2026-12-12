<?php
// controllers/admin/utilisateur_delete.php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/Utilisateur.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_GET['idDeleted'])) {
    $id = intval($_GET['idDeleted']);

    // Empêcher la suppression de son propre compte
    if ($id == intval($_SESSION['user_id'])) {
        header("Location: utilisateur_read.php?error=self");
        exit;
    }

    Utilisateur::deleteUtilisateur('utilisateurs', $conn, $id);
    ajouterJournal($conn, 'Suppression utilisateur', 'Utilisateur ID ' . $id . ' supprim?');
}

header("Location: utilisateur_read.php");
exit;
?>
