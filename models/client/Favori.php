<?php
class Favori {
    public static $errorMsg = ""; public static $successMsg = "";
    public static function ajouter($conn, $clientId, $produitId) {
        $clientId = intval($clientId); $produitId = intval($produitId);
        $check = mysqli_query($conn, "SELECT id FROM favoris WHERE client_id=$clientId AND produit_id=$produitId");
        if ($check && mysqli_num_rows($check) > 0) { self::$errorMsg = "Déjà en favoris."; return false; }
        $ok = mysqli_query($conn, "INSERT INTO favoris (client_id, produit_id) VALUES ($clientId, $produitId)");
        if ($ok) { self::$successMsg = "Ajout? aux favoris."; return true; }
        self::$errorMsg = "Erreur."; return false;
    }
    public static function supprimer($conn, $clientId, $produitId) {
        $clientId = intval($clientId); $produitId = intval($produitId);
        $ok = mysqli_query($conn, "DELETE FROM favoris WHERE client_id=$clientId AND produit_id=$produitId");
        if ($ok) { self::$successMsg = "Retir? des favoris."; return true; }
        self::$errorMsg = "Erreur."; return false;
    }
    public static function selectByClient($conn, $clientId) {
        $clientId = intval($clientId);
        $sql = "SELECT f.*, p.nom, p.prix_vente, p.image, p.code_barres, p.stock, c.nom as categorie_nom
                FROM favoris f LEFT JOIN produits p ON f.produit_id=p.id LEFT JOIN categories c ON p.categorie_id=c.id
                WHERE f.client_id=$clientId ORDER BY f.id DESC";
        $res = mysqli_query($conn, $sql); $data=array(); if($res){ while($row=mysqli_fetch_assoc($res)){ $data[]=$row; } } return $data;
    }
    public static function estFavori($conn, $clientId, $produitId) {
        $clientId = intval($clientId); $produitId = intval($produitId);
        $res = mysqli_query($conn, "SELECT id FROM favoris WHERE client_id=$clientId AND produit_id=$produitId LIMIT 1");
        return ($res && mysqli_num_rows($res) > 0);
    }
}
?>
