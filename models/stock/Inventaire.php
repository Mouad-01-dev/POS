<?php
class Inventaire {
    public $produit_id;
    public $gestionnaire_id;
    public $stock_theorique;
    public $stock_reel;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($produit_id, $gestionnaire_id, $stock_theorique, $stock_reel) {
        $this->produit_id = $produit_id;
        $this->gestionnaire_id = $gestionnaire_id;
        $this->stock_theorique = $stock_theorique;
        $this->stock_reel = $stock_reel;
    }

    public function insertInventaire($conn) {
        $produitId = intval($this->produit_id);
        $gestionnaireId = intval($this->gestionnaire_id);
        $stockTheorique = intval($this->stock_theorique);
        $stockReel = intval($this->stock_reel);
        $ecart = $stockReel - $stockTheorique;

        mysqli_begin_transaction($conn);

        $sql = "INSERT INTO inventaires (produit_id, gestionnaire_id, stock_theorique, stock_reel, date_inventaire)
                VALUES ($produitId, $gestionnaireId, $stockTheorique, $stockReel, NOW())";
        $ok1 = mysqli_query($conn, $sql);

        $ok2 = true;
        $ok3 = true;
        if ($ecart != 0) {
            $sql2 = "UPDATE produits SET stock = $stockReel WHERE id = $produitId";
            $ok2 = mysqli_query($conn, $sql2);

            $type = ($ecart > 0) ? 'entree' : 'ajustement';
            $qteMvt = abs($ecart);
            $motif = mysqli_real_escape_string($conn, "Ajustement inventaire (?cart $ecart)");
            $sql3 = "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, date_mouvement)
                     VALUES ($produitId, 'ajustement', $qteMvt, '$motif', NOW())";
            $ok3 = mysqli_query($conn, $sql3);
        }

        if ($ok1 && $ok2 && $ok3) {
            mysqli_commit($conn);
            self::$successMsg = "Inventaire enregistré. ?cart : $ecart";
            return true;
        } else {
            mysqli_rollback($conn);
            self::$errorMsg = "Erreur lors de l'inventaire.";
            return false;
        }
    }

    public static function selectAllInventaires($conn) {
        $sql = "SELECT i.*, p.nom as produit_nom, p.code_barres, u.nom as gestionnaire_nom,
                (i.stock_reel - i.stock_theorique) as ecart
                FROM inventaires i
                LEFT JOIN produits p ON i.produit_id = p.id
                LEFT JOIN utilisateurs u ON i.gestionnaire_id = u.id
                ORDER BY i.date_inventaire DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }
}
?>
