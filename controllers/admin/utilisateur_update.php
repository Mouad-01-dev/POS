<?php
// controllers/admin/utilisateur_update.php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/Utilisateur.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$emailValue = "";
$roleValue = "";
$actifValue = 1;
$id = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// R?cup?rer l'utilisateur ? modifier
if (isset($_GET['idUpdated'])) {
    $id = intval($_GET['idUpdated']);
    $user = Utilisateur::selectUtilisateurById('utilisateurs', $conn, $id);
    if ($user != null) {
        $nomValue = $user['nom'];
        $emailValue = $user['email'];
        $roleValue = $user['role'];
        $actifValue = $user['actif'];
    }
}

// Traitement du formulaire
if (isset($_POST["submit"])) {
    $id = intval($_POST["id"]);
    $nomValue = trim($_POST["nom"]);
    $emailValue = trim($_POST["email"]);
    $roleValue = $_POST["role"];
    $actifValue = isset($_POST["actif"]) ? 1 : 0;

    if (empty($nomValue) || empty($emailValue) || empty($roleValue)) {
        $errorMesage = "All fields must be filled out!";
    } else if (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
        $errorMesage = "Email invalide.";
    } else {
        $userObj = new Utilisateur($nomValue, $emailValue, '', $roleValue, $actifValue, 0);
        Utilisateur::updateUtilisateur($userObj, 'utilisateurs', $conn, $id);
        $successMesage = Utilisateur::$successMsg;
        $errorMesage = Utilisateur::$errorMsg;

        // R?initialiser le mot de passe si demand?
        if (!empty($_POST['password'])) {
            Utilisateur::updatePassword('utilisateurs', $conn, $id, $_POST['password']);
            $successMesage = "Utilisateur modifi? (mot de passe r?initialis?).";
        }

        ajouterJournal($conn, 'Modification utilisateur', 'Utilisateur ID ' . $id . ' modifi?');
    }
}

include('../../views/admin/utilisateur_form.php');
?>
