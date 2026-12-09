<?php
class LigneVente {
    public static function selectByVente($conn, $venteId) {
        $venteId = intval($venteId);
        $sql = "SELECT lv.*, p.nom as produit_nom, p.code_barres FROM lignes_vente lv LEFT JOIN produits p ON lv.produit_id=p.id WHERE lv.vente_id=$venteId";
        $res = mysqli_query($conn, $sql);
        $data = array();
        if ($res) { while($row=mysqli_fetch_assoc($res)) { $data[]=$row; } }
        return $data;
    }
}
?>
