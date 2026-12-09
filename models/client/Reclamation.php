<?php
class Reclamation {
    public static $errorMsg = ""; public static $successMsg = "";
    public static function insertReclamation($conn, $clientId, $sujet, $message) {
        $clientId = intval($clientId);
        $sujet = mysqli_real_escape_string($conn, $sujet);
        $message = mysqli_real_escape_string($conn, $message);
        $sql = "INSERT INTO reclamations (client_id, sujet, message, statut, date_reclamation) VALUES ($clientId, '$sujet', '$message', 'en_attente', NOW())";
        if (mysqli_query($conn, $sql)) { self::$successMsg = "R?clamation envoy?e."; return true; }
        self::$errorMsg = "Erreur : " . mysqli_error($conn); return false;
    }
    public static function selectByClient($conn, $clientId) {
        $clientId = intval($clientId);
        $res = mysqli_query($conn, "SELECT * FROM reclamations WHERE client_id=$clientId ORDER BY date_reclamation DESC");
        $data=array(); if($res){ while($row=mysqli_fetch_assoc($res)){ $data[]=$row; } } return $data;
    }
}
?>
