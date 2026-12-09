<?php
class Paiement {
    public static function selectByVente($conn, $venteId) {
        $venteId = intval($venteId);
        $res = mysqli_query($conn, "SELECT * FROM paiements WHERE vente_id=$venteId LIMIT 1");
        if ($res) { return mysqli_fetch_assoc($res); }
        return null;
    }
}
?>
