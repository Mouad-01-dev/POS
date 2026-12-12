<?php
// includes/auth.php
// Démarre la session et vérifie le rôle autorisé

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php');
    exit;
}

// Vérifier expiration de session (30 minutes)
$duree = 30 * 60;
if (isset($_SESSION['derniere_activite']) && (time() - $_SESSION['derniere_activite'] > $duree)) {
    session_unset();
    session_destroy();
    header('Location: ../../index.php?expire=1');
    exit;
}
// Mettre à jour l'activité
$_SESSION['derniere_activite'] = time();

// Vérifier le rôle autorisé (la variable $roleAutorise doit être définie avant include)
if (isset($roleAutorise)) {
    if ($_SESSION['user_role'] != $roleAutorise) {
        die("Accès refusé.");
    }
}

// Fonction simple pour enregistrer une action dans le journal
function ajouterJournal($conn, $action, $details) {
    $utilisateurId = intval($_SESSION['user_id']);
    $actionSafe = mysqli_real_escape_string($conn, $action);
    $detailsSafe = mysqli_real_escape_string($conn, $details);
    $ip = '';
    if (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = mysqli_real_escape_string($conn, $_SERVER['REMOTE_ADDR']);
    }
    $sql = "INSERT INTO journal (utilisateur_id, action, details, ip, date_action) VALUES ($utilisateurId, '$actionSafe', '$detailsSafe', '$ip', NOW())";
    mysqli_query($conn, $sql);
}
?>
