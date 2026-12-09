<?php
class Ticket {
    public static function getVenteComplete($conn, $venteId) {
        $venteId = intval($venteId);
        $sql = "SELECT v.*, u.nom as caissier_nom, c.nom as client_nom, ca.date_ouverture
                FROM ventes v
                LEFT JOIN utilisateurs u ON v.caissier_id = u.id
                LEFT JOIN utilisateurs c ON v.client_id = c.id
                LEFT JOIN caisses ca ON v.caisse_id = ca.id
                WHERE v.id=$venteId LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res) { return mysqli_fetch_assoc($res); }
        return null;
    }
}
?>
