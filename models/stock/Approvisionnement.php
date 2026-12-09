<?php
class Approvisionnement {
    public $produit_id;
    public $fournisseur_id;
    public $gestionnaire_id;
    public $quantite;
    public $prix_achat;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($produit_id, $fournisseur_id, $gestionnaire_id, $quantite, $prix_achat) {
        $this->produit_id = $produit_id;
        $this->fournisseur_id = $fournisseur_id;
        $this->gestionnaire_id = $gestionnaire_id;
        $this->quantite = $quantite;
        $this->prix_achat = $prix_achat;
    }

    // Enregistrer un approvisionnement + augmenter stock + cr?er mouvement (transaction)
    public function insertApprovisionnement($conn) {
        $produitId = intval($this->produit_id);
        $fournisseurId = intval($this->fournisseur_id);
        $gestionnaireId = intval($this->gestionnaire_id);
        $quantite = intval($this->quantite);
        $prixAchat = floatval($this->prix_achat);

        mysqli_begin_transaction($conn);

        $sql = "INSERT INTO approvisionnements (produit_id, fournisseur_id, gestionnaire_id, quantite, prix_achat, date_appro)
                VALUES ($produitId, $fournisseurId, $gestionnaireId, $quantite, $prixAchat, NOW())";
        $ok1 = mysqli_query($conn, $sql);

        $sql2 = "UPDATE produits SET stock = stock + $quantite, prix_achat = $prixAchat WHERE id = $produitId";
        $ok2 = mysqli_query($conn, $sql2);

        $motif = mysqli_real_escape_string($conn, "Approvisionnement fournisseur #$fournisseurId");
        $sql3 = "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, date_mouvement)
                 VALUES ($produitId, 'entree', $quantite, '$motif', NOW())";
        $ok3 = mysqli_query($conn, $sql3);

        if ($ok1 && $ok2 && $ok3) {
            mysqli_commit($conn);
            self::$successMsg = "Approvisionnement enregistr? avec succ?s.";
            return true;
        } else {
            mysqli_rollback($conn);
            self::$errorMsg = "Erreur lors de l'approvisionnement.";
            return false;
        }
    }

    public static function selectAllApprovisionnements($conn) {
        $sql = "SELECT a.*, p.nom as produit_nom, f.nom as fournisseur_nom, u.nom as gestionnaire_nom
                FROM approvisionnements a
                LEFT JOIN produits p ON a.produit_id = p.id
                LEFT JOIN fournisseurs f ON a.fournisseur_id = f.id
                LEFT JOIN utilisateurs u ON a.gestionnaire_id = u.id
                ORDER BY a.date_appro DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }
}
?>
