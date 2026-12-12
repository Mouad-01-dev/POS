<?php
$roleAutorise = 'caissier';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/caissier/Caisse.php');
include('../../models/caissier/Vente.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$caisseOuverte = Caisse::getCaisseOuverte($conn, $_SESSION['user_id']);
$errorMesage = ""; $successMesage = "";

// Clients pour fidélité (optionnel)
$clients = array();
$r = mysqli_query($conn, "SELECT id, nom, email FROM utilisateurs WHERE role='client' AND actif=1 ORDER BY nom");
if ($r) { while($row=mysqli_fetch_assoc($r)) { $clients[] = $row; } }

// Produits pour scan/recherche côté? JS (pas de fetch)
$produits = array();
$r2 = mysqli_query($conn, "SELECT id, nom, code_barres, prix_vente, stock FROM produits ORDER BY nom");
if ($r2) { while($row=mysqli_fetch_assoc($r2)) { $produits[] = $row; } }

// Validation vente via POST classique (pas fetch)
if (isset($_POST['valider_vente'])) {
    if (!$caisseOuverte) {
        $errorMesage = "Aucune caisse ouverte.";
    } else {
        $panierJson = isset($_POST['panier_json']) ? $_POST['panier_json'] : '[]';
        $panier = json_decode($panierJson, true);
        if (!is_array($panier)) { $panier = array(); }
        $remise = isset($_POST['remise']) ? floatval($_POST['remise']) : 0;
        $modePaiement = isset($_POST['mode_paiement']) ? $_POST['mode_paiement'] : 'especes';
        $montantRecu = isset($_POST['montant_recu']) ? floatval($_POST['montant_recu']) : 0;
        $clientId = (isset($_POST['client_id']) && $_POST['client_id'] !== '') ? intval($_POST['client_id']) : null;

        $venteId = Vente::enregistrerVente($conn, $caisseOuverte['id'], $_SESSION['user_id'], $clientId, $remise, $panier, $modePaiement, $montantRecu);
        if ($venteId > 0) {
            ajouterJournal($conn, 'Vente', 'Vente #' . $venteId);
            header("Location: ../../controllers/caissier/ticket.php?vente_id=" . $venteId);
            exit;
        } else {
            $errorMesage = Vente::$errorMsg;
        }
    }
}

include('../../views/caissier/vente.php');
?>
