<?php
// controllers/inscription.php
// Inscription d'un client (style TP)

session_start();

include(__DIR__ . '/../config/Connection.php');
include(__DIR__ . '/../models/Utilisateur.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$emailValue = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom"]);
    $emailValue = trim($_POST["email"]);
    $passwordValue = $_POST["password"];
    $confirmValue = $_POST["confirm_password"];

    if (empty($nomValue) || empty($emailValue) || empty($passwordValue) || empty($confirmValue)) {
        $errorMesage = "All fields must be filled out!";
    } else if (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
        $errorMesage = "Email invalide.";
    } else if ($passwordValue != $confirmValue) {
        $errorMesage = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $existe = Utilisateur::selectUtilisateurByEmail('utilisateurs', $conn, $emailValue);
        if ($existe != null) {
            $errorMesage = "Cet email existe déjà.";
        } else {
            // Créer le client
            $client = new Utilisateur($nomValue, $emailValue, $passwordValue, 'client', 1, 0);
            $newId = $client->insertUtilisateur('utilisateurs', $conn);

            if ($newId > 0) {
                // Créer la carte de fidélité
                $codeCarte = 'FID' . str_pad($newId, 9, '0', STR_PAD_LEFT);
                $codeCarte = mysqli_real_escape_string($conn, $codeCarte);
                $clientId = intval($newId);
                $sqlCarte = "INSERT INTO cartes_fidelite (client_id, code_carte, points, niveau) VALUES ($clientId, '$codeCarte', 0, 'Bronze')";
                mysqli_query($conn, $sqlCarte);

                $successMesage = "Compte créé avec succès. Vous pouvez vous connecter.";
                $nomValue = "";
                $emailValue = "";
            } else {
                $errorMesage = "Erreur lors de l'inscription.";
            }
        }
    }
}

include(__DIR__ . '/../views/auth/inscription.php');
?>
