<?php
class Fournisseur {
    public $nom;
    public $telephone;
    public $adresse;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($nom, $telephone, $adresse) {
        $this->nom = $nom;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
    }

    public function insertFournisseur($tableName, $conn) {
        $nom = mysqli_real_escape_string($conn, $this->nom);
        $tel = mysqli_real_escape_string($conn, $this->telephone);
        $adresse = mysqli_real_escape_string($conn, $this->adresse);
        $sql = "INSERT INTO $tableName (nom, telephone, adresse) VALUES ('$nom', '$tel', '$adresse')";
        if (mysqli_query($conn, $sql)) { self::$successMsg = "Fournisseur ajout? avec succ?s."; }
        else { self::$errorMsg = "Erreur : " . mysqli_error($conn); }
    }

    public static function selectAllFournisseurs($tableName, $conn) {
        $sql = "SELECT * FROM $tableName ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }

    public static function selectFournisseurById($tableName, $conn, $id) {
        $id = intval($id);
        $result = mysqli_query($conn, "SELECT * FROM $tableName WHERE id=$id");
        if ($result) { return mysqli_fetch_assoc($result); }
        return null;
    }

    public static function updateFournisseur($fournisseur, $tableName, $conn, $id) {
        $id = intval($id);
        $nom = mysqli_real_escape_string($conn, $fournisseur->nom);
        $tel = mysqli_real_escape_string($conn, $fournisseur->telephone);
        $adresse = mysqli_real_escape_string($conn, $fournisseur->adresse);
        $sql = "UPDATE $tableName SET nom='$nom', telephone='$tel', adresse='$adresse' WHERE id=$id";
        if (mysqli_query($conn, $sql)) { self::$successMsg = "Fournisseur modifi? avec succ?s."; }
        else { self::$errorMsg = "Erreur : " . mysqli_error($conn); }
    }

    public static function deleteFournisseur($tableName, $conn, $id) {
        $id = intval($id);
        if (mysqli_query($conn, "DELETE FROM $tableName WHERE id=$id")) { self::$successMsg = "Fournisseur supprim?."; }
        else { self::$errorMsg = "Erreur : " . mysqli_error($conn); }
    }
}
?>
