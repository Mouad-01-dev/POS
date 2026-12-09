<?php
// controllers/admin/utilisateur_create.php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/Utilisateur.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$emailValue = "";
$roleValue = "caissier";
$actifValue = 1;

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom"]);
    $emailValue = trim($_POST["email"]);
    $passwordValue = $_POST["password"];
    $roleValue = $_POST["role"];
    $actifValue = isset($_POST["actif"]) ? 1 : 0;

    if (empty($nomValue) || empty($emailValue) || empty($passwordValue) || empty($roleValue)) {
        $errorMesage = "All fields must be filled out!";
    } else if (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
        $errorMesage = "Email invalide.";
    } else {
        // Vérifier email unique
        $existe = Utilisateur::selectUtilisateurByEmail('utilisateurs', $conn, $emailValue);
        if ($existe != null) {
            $errorMesage = "Cet email existe déjà.";
        } else {
            $user = new Utilisateur($nomValue, $emailValue, $passwordValue, $roleValue, $actifValue, 0);
            $user->insertUtilisateur('utilisateurs', $conn);
            $successMesage = Utilisateur::$successMsg;
            $errorMesage = Utilisateur::$errorMsg;

            // Journal
            ajouterJournal($conn, 'Création utilisateur', 'Création du compte : ' . $emailValue . ' (' . $roleValue . ')');

            // vider le formulaire
            if ($successMesage != "") {
                $nomValue = "";
                $emailValue = "";
                $roleValue = "caissier";
                $actifValue = 1;
            }
        }
    }
}

include('../../views/admin/utilisateur_form.php');
?>
