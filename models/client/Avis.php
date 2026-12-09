<?php
class Avis {
    public static $errorMsg = ""; public static $successMsg = "";
    public static function insertAvis($conn, $clientId, $produitId, $note, $commentaire) {
        $clientId = intval($clientId); $produitId = intval($produitId); $note = intval($note);
        $commentaire = mysqli_real_escape_string($conn, $commentaire);
        if ($note < 1 || $note > 5) { self::$errorMsg = "Note invalide."; return false; }
        $sql = "INSERT INTO avis (client_id, produit_id, note, commentaire, date_avis) VALUES ($clientId, $produitId, $note, '$commentaire', NOW())";
        if (mysqli_query($conn, $sql)) { self::$successMsg = "Avis ajout?."; return true; }
        self::$errorMsg = "Erreur : " . mysqli_error($conn); return false;
    }
    public static function selectByProduit($conn, $produitId) {
        $produitId = intval($produitId);
        $sql = "SELECT a.*, u.nom as client_nom FROM avis a LEFT JOIN utilisateurs u ON a.client_id=u.id WHERE a.produit_id=$produitId ORDER BY a.date_avis DESC";
        $res = mysqli_query($conn, $sql); $data=array(); if($res){ while($row=mysqli_fetch_assoc($res)){ $data[]=$row; } } return $data;
    }
    public static function selectByClient($conn, $clientId) {
        $clientId = intval($clientId);
        $sql = "SELECT a.*, p.nom as produit_nom FROM avis a LEFT JOIN produits p ON a.produit_id=p.id WHERE a.client_id=$clientId ORDER BY a.date_avis DESC";
        $res = mysqli_query($conn, $sql); $data=array(); if($res){ while($row=mysqli_fetch_assoc($res)){ $data[]=$row; } } return $data;
    }
}
?>
