<?php
// controllers/admin/utilisateur_toggle.php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/Utilisateur.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $user = Utilisateur::selectUtilisateurById('utilisateurs', $conn, $id);
    if ($user != null) {
        $nouvelEtat = (intval($user['actif']) == 1) ? 0 : 1;
        Utilisateur::setActif('utilisateurs', $conn, $id, $nouvelEtat);
        $etatTxt = ($nouvelEtat == 1) ? 'activ?' : 'd?sactiv?';
        ajouterJournal($conn, 'Activation utilisateur', 'Utilisateur ID ' . $id . ' ' . $etatTxt);
    }
}

header("Location: utilisateur_read.php");
exit;
?>
