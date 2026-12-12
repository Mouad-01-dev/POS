<?php
// models/admin/Categorie.php

class Categorie {
    public $nom;
    public $description;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($nom, $description) {
        $this->nom = $nom;
        $this->description = $description;
    }

    public function insertCategorie($tableName, $conn) {
        $nom = mysqli_real_escape_string($conn, $this->nom);
        $description = mysqli_real_escape_string($conn, $this->description);

        $sql = "INSERT INTO $tableName (nom, description) VALUES ('$nom', '$description')";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Catégorie ajoutée avec succès.";
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
        }
    }

    public static function selectAllCategories($tableName, $conn) {
        $sql = "SELECT * FROM $tableName ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public static function selectCategorieById($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "SELECT * FROM $tableName WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    public static function updateCategorie($categorie, $tableName, $conn, $id) {
        $id = intval($id);
        $nom = mysqli_real_escape_string($conn, $categorie->nom);
        $description = mysqli_real_escape_string($conn, $categorie->description);

        $sql = "UPDATE $tableName SET nom='$nom', description='$description' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Catégorie modifiée avec succès.";
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
        }
    }

    public static function deleteCategorie($tableName, $conn, $id) {
        $id = intval($id);
        // Vérifier si la catégorie contient des produits
        $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM produits WHERE categorie_id=$id");
        $row = mysqli_fetch_assoc($check);
        if ($row && intval($row['total']) > 0) {
            self::$errorMsg = "Suppression refusée : cette catégorie contient des produits.";
            return false;
        }
        $sql = "DELETE FROM $tableName WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Catégorie supprimée avec succès.";
            return true;
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
            return false;
        }
    }
}
?>
