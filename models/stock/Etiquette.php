<?php
class Etiquette {
    // Retourne les produits pour l'impression d'?tiquettes
    public static function selectProduitsPourEtiquettes($conn) {
        $sql = "SELECT id, nom, code_barres, prix_vente FROM produits ORDER BY nom ASC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }
}
?>
