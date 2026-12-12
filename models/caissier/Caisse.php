<?php
class Caisse {
    public static $errorMsg = "";
    public static $successMsg = "";

    public static function getCaisseOuverte($conn, $caissierId) {
        $caissierId = intval($caissierId);
        $sql = "SELECT * FROM caisses WHERE caissier_id=$caissierId AND date_fermeture IS NULL ORDER BY id DESC LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res) { return mysqli_fetch_assoc($res); }
        return null;
    }

    public static function ouvrirCaisse($conn, $caissierId, $fondInitial) {
        $caissierId = intval($caissierId);
        $fond = floatval($fondInitial);
        // vérifier si déjà ouverte
        $ouverte = self::getCaisseOuverte($conn, $caissierId);
        if ($ouverte) { self::$errorMsg = "Une caisse est déjà ouverte."; return false; }
        $sql = "INSERT INTO caisses (caissier_id, date_ouverture, fond_initial, total_encaisse, ecart) VALUES ($caissierId, NOW(), $fond, 0, 0)";
        if (mysqli_query($conn, $sql)) { self::$successMsg = "Caisse ouverte avec succès."; return true; }
        self::$errorMsg = "Erreur : " . mysqli_error($conn);
        return false;
    }

    public static function fermerCaisse($conn, $caisseId, $montantReel) {
        $caisseId = intval($caisseId);
        $montantReel = floatval($montantReel);
        // total encaiss? = somme des ventes de la caisse
        $res = mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as total FROM ventes WHERE caisse_id=$caisseId");
        $row = mysqli_fetch_assoc($res);
        $totalVentes = $row ? floatval($row['total']) : 0;
        // récupérer fond initial
        $res2 = mysqli_query($conn, "SELECT fond_initial FROM caisses WHERE id=$caisseId");
        $c = mysqli_fetch_assoc($res2);
        $fond = $c ? floatval($c['fond_initial']) : 0;
        $theorique = $fond + $totalVentes;
        $ecart = $montantReel - $theorique;
        $sql = "UPDATE caisses SET date_fermeture=NOW(), total_encaisse=$totalVentes, ecart=$ecart WHERE id=$caisseId";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Caisse fermée. Total ventes: " . number_format($totalVentes,2,',',' ') . " DH. écart : " . number_format($ecart,2,',',' ') . " DH.";
            return true;
        }
        self::$errorMsg = "Erreur : " . mysqli_error($conn);
        return false;
    }
}
?>
