<?php
class Retour {
    public static $errorMsg = "";
    public static $successMsg = "";

    public static function enregistrerRetour($conn, $venteId, $motif) {
        $venteId = intval($venteId);
        $motif = mysqli_real_escape_string($conn, $motif);
        // v?rifier vente existe
        $resV = mysqli_query($conn, "SELECT id FROM ventes WHERE id=$venteId");
        if (!$resV || mysqli_num_rows($resV) == 0) { self::$errorMsg = "Vente introuvable."; return false; }
        // v?rifier pas d?j? retourn?e
        $resR = mysqli_query($conn, "SELECT id FROM retours WHERE vente_id=$venteId");
        if ($resR && mysqli_num_rows($resR) > 0) { self::$errorMsg = "Cette vente a d?j? ?t? retourn?e."; return false; }

        mysqli_begin_transaction($conn);
        $ok1 = mysqli_query($conn, "INSERT INTO retours (vente_id, motif, date_retour) VALUES ($venteId, '$motif', NOW())");
        // remettre le stock
        $lignes = mysqli_query($conn, "SELECT produit_id, quantite FROM lignes_vente WHERE vente_id=$venteId");
        $okAll = true;
        if ($lignes) {
            while ($l = mysqli_fetch_assoc($lignes)) {
                $pid = intval($l['produit_id']);
                $qte = intval($l['quantite']);
                $ok2 = mysqli_query($conn, "UPDATE produits SET stock = stock + $qte WHERE id=$pid");
                $motifM = mysqli_real_escape_string($conn, "Retour vente #$venteId");
                $ok3 = mysqli_query($conn, "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, date_mouvement) VALUES ($pid, 'entree', $qte, '$motifM', NOW())");
                if (!$ok2 || !$ok3) { $okAll = false; break; }
            }
        }
        if ($ok1 && $okAll) { mysqli_commit($conn); self::$successMsg = "Retour enregistr? et stock remis ? jour."; return true; }
        mysqli_rollback($conn); self::$errorMsg = "Erreur lors du retour."; return false;
    }

    public static function selectAll($conn) {
        $sql = "SELECT r.*, v.total as vente_total, v.date_vente FROM retours r LEFT JOIN ventes v ON r.vente_id=v.id ORDER BY r.date_retour DESC";
        $res = mysqli_query($conn, $sql);
        $data = array();
        if ($res) { while($row=mysqli_fetch_assoc($res)) { $data[]=$row; } }
        return $data;
    }
}
?>
