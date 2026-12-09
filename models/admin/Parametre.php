<?php
// models/admin/Parametre.php

class Parametre {
    public $nom_magasin;
    public $adresse;
    public $telephone;
    public $taux_tva;
    public $devise;
    public $logo;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($nom_magasin, $adresse, $telephone, $taux_tva, $devise, $logo) {
        $this->nom_magasin = $nom_magasin;
        $this->adresse = $adresse;
        $this->telephone = $telephone;
        $this->taux_tva = $taux_tva;
        $this->devise = $devise;
        $this->logo = $logo;
    }

    public static function selectParametre($tableName, $conn) {
        $sql = "SELECT * FROM $tableName LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    public static function updateParametre($parametre, $tableName, $conn, $id) {
        $id = intval($id);
        $nom = mysqli_real_escape_string($conn, $parametre->nom_magasin);
        $adresse = mysqli_real_escape_string($conn, $parametre->adresse);
        $telephone = mysqli_real_escape_string($conn, $parametre->telephone);
        $tauxTva = floatval($parametre->taux_tva);
        $devise = mysqli_real_escape_string($conn, $parametre->devise);
        $logo = mysqli_real_escape_string($conn, $parametre->logo);

        $sql = "UPDATE $tableName SET nom_magasin='$nom', adresse='$adresse', telephone='$telephone', taux_tva=$tauxTva, devise='$devise', logo='$logo' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Paramètres mis à jour avec succès.";
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
        }
    }
}
?>
