<?php
// controllers/login.php
// Traitement de la connexion (style TP)

session_start();

include(__DIR__ . '/../config/Connection.php');
include(__DIR__ . '/../models/Utilisateur.php');

$errorMesage = "";
$emailValue = "";
$passwordValue = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Si déjà connecté, rediriger selon le rôle
if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
    $role = $_SESSION['user_role'];
    if ($role == 'admin') { header('Location: controllers/admin/dashboard.php'); exit; }
    if ($role == 'stock') { header('Location: controllers/stock/produit_read.php'); exit; }
    if ($role == 'caissier') { header('Location: controllers/caissier/vente.php'); exit; }
    if ($role == 'client') { header('Location: controllers/client/catalogue_read.php'); exit; }
}

if (isset($_POST["submit"])) {
    $emailValue = trim($_POST["email"]);
    $passwordValue = $_POST["password"];

    if (empty($emailValue) || empty($passwordValue)) {
        $errorMesage = "Tous les champs sont obligatoires.";
    } else {
        // Connexion par email ou par numero de telephone (accepte 077..., +212..., 00212...)
        $user = Utilisateur::selectUtilisateurByEmail('utilisateurs', $conn, $emailValue);
        if ($user == null) {
            $telNorm = Utilisateur::normaliserTelephone($emailValue);
            if ($telNorm !== '') {
                $user = Utilisateur::selectUtilisateurByTelephone('utilisateurs', $conn, $telNorm);
            }
        }

        if ($user == null) {
            $errorMesage = "Identifiant ou mot de passe incorrect.";
        } else if (intval($user['actif']) != 1) {
            $errorMesage = "Compte desactive. Contactez l'administrateur.";
        } else if (intval($user['tentatives']) >= 5) {
            $errorMesage = "Compte bloque apres 5 tentatives.";
        } else if (!password_verify($passwordValue, $user['mot_de_passe'])) {
            // Mauvais mot de passe : on augmente les tentatives
            $tentatives = intval($user['tentatives']) + 1;
            Utilisateur::updateTentatives('utilisateurs', $conn, $user['id'], $tentatives);
            if ($tentatives >= 5) {
                Utilisateur::bloquerUtilisateur('utilisateurs', $conn, $user['id']);
                $errorMesage = "Compte bloqué après 5 tentatives.";
            } else {
                $reste = 5 - $tentatives;
                $errorMesage = "Email ou mot de passe incorrect. Tentatives restantes : $reste";
            }
        } else {
            // Connexion réussie
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['derniere_activite'] = time();

            Utilisateur::enregistrerConnexion('utilisateurs', $conn, $user['id']);

            // Journal
            $ip = isset($_SERVER['REMOTE_ADDR']) ? mysqli_real_escape_string($conn, $_SERVER['REMOTE_ADDR']) : '';
            $uid = intval($user['id']);
            mysqli_query($conn, "INSERT INTO journal (utilisateur_id, action, details, ip, date_action) VALUES ($uid, 'Connexion', 'Connexion réussie', '$ip', NOW())");

            // Redirection selon le rôle
            if ($user['role'] == 'admin') { header('Location: controllers/admin/dashboard.php'); exit; }
            if ($user['role'] == 'stock') { header('Location: controllers/stock/produit_read.php'); exit; }
            if ($user['role'] == 'caissier') { header('Location: controllers/caissier/vente.php'); exit; }
            if ($user['role'] == 'client') { header('Location: controllers/client/catalogue_read.php'); exit; }

            header('Location: index.php');
            exit;
        }
    }
}

// Afficher la vue de connexion
include(__DIR__ . '/../views/auth/login.php');
?>
