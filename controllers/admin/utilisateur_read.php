<?php
// controllers/admin/utilisateur_read.php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/Utilisateur.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Liste des utilisateurs
$utilisateurs = Utilisateur::selectAllUtilisateurs('utilisateurs', $conn);

include('../../views/admin/utilisateurs.php');
?>
