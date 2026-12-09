<?php
class CarteFidelite {
    public static function selectByClient($conn, $clientId) {
        $clientId = intval($clientId);
        $res = mysqli_query($conn, "SELECT * FROM cartes_fidelite WHERE client_id=$clientId LIMIT 1");
        if ($res) { return mysqli_fetch_assoc($res); }
        return null;
    }
}
?>
