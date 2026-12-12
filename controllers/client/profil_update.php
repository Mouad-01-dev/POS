<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/Utilisateur.php');

$errorMesage = ""; $successMesage = "";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$user = Utilisateur::selectUtilisateurById('utilisateurs', $conn, $_SESSION['user_id']);
$nomValue = $user ? $user['nom'] : '';
$emailValue = $user ? $user['email'] : '';

if (isset($_POST['submit'])) {
    $nomValue = trim($_POST['nom']);
    $emailValue = trim($_POST['email']);
    $passwordValue = $_POST['password'];

    if (empty($nomValue) || empty($emailValue)) { $errorMesage = "All fields must be filled out!"; }
    else if (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) { $errorMesage = "Email invalide."; }
    else {
        // vérifier email unique
        $existe = Utilisateur::selectUtilisateurByEmail('utilisateurs', $conn, $emailValue);
        if ($existe && intval($existe['id']) != intval($_SESSION['user_id'])) {
            $errorMesage = "Cet email est déjà utilis?.";
        } else {
            $id = intval($_SESSION['user_id']);
            $nom = mysqli_real_escape_string($conn, $nomValue);
            $email = mysqli_real_escape_string($conn, $emailValue);
            if (!empty($passwordValue)) {
                $hash = password_hash($passwordValue, PASSWORD_DEFAULT);
                $sql = "UPDATE utilisateurs SET nom='$nom', email='$email', mot_de_passe='$hash' WHERE id=$id";
            } else {
                $sql = "UPDATE utilisateurs SET nom='$nom', email='$email' WHERE id=$id";
            }
            if (mysqli_query($conn, $sql)) {
                $_SESSION['user_nom'] = $nomValue;
                $_SESSION['user_email'] = $emailValue;
                $successMesage = "Profil mis à jour.";
            } else {
                $errorMesage = "Erreur lors de la mise à jour.";
            }
        }
    }
}
include('../../views/client/profil.php');
?>
