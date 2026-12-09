<?php
class MouvementStock {
    public static function selectAllMouvements($conn) {
        $sql = "SELECT m.*, p.nom as produit_nom, p.code_barres
                FROM mouvements_stock m
                LEFT JOIN produits p ON m.produit_id = p.id
                ORDER BY m.date_mouvement DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }

    public static function insertMouvement($conn, $produitId, $type, $quantite, $motif) {
        $produitId = intval($produitId);
        $type = mysqli_real_escape_string($conn, $type);
        $quantite = intval($quantite);
        $motif = mysqli_real_escape_string($conn, $motif);
        $sql = "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, date_mouvement)
                VALUES ($produitId, '$type', $quantite, '$motif', NOW())";
        return mysqli_query($conn, $sql);
    }
}
?>
