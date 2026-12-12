<?php
class Produit {
    public $nom;
    public $code_barres;
    public $prix_achat;
    public $prix_vente;
    public $stock;
    public $seuil_alerte;
    public $date_peremption;
    public $image;
    public $categorie_id;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($nom, $code_barres, $prix_achat, $prix_vente, $stock, $seuil_alerte, $date_peremption, $image, $categorie_id) {
        $this->nom = $nom;
        $this->code_barres = $code_barres;
        $this->prix_achat = $prix_achat;
        $this->prix_vente = $prix_vente;
        $this->stock = $stock;
        $this->seuil_alerte = $seuil_alerte;
        $this->date_peremption = $date_peremption;
        $this->image = $image;
        $this->categorie_id = $categorie_id;
    }

    public function insertProduit($tableName, $conn) {
        $nom = mysqli_real_escape_string($conn, $this->nom);
        $code = mysqli_real_escape_string($conn, $this->code_barres);
        $prixAchat = floatval($this->prix_achat);
        $prixVente = floatval($this->prix_vente);
        $stock = intval($this->stock);
        $seuil = intval($this->seuil_alerte);
        $datePeremption = $this->date_peremption ? "'" . mysqli_real_escape_string($conn, $this->date_peremption) . "'" : "NULL";
        $image = mysqli_real_escape_string($conn, $this->image);
        $categorieId = intval($this->categorie_id);

        $sql = "INSERT INTO $tableName (nom, code_barres, prix_achat, prix_vente, stock, seuil_alerte, date_peremption, image, categorie_id)
                VALUES ('$nom', '$code', $prixAchat, $prixVente, $stock, $seuil, $datePeremption, '$image', $categorieId)";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Produit ajout? avec succès.";
            return mysqli_insert_id($conn);
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
            return 0;
        }
    }

    public static function selectAllProduits($tableName, $conn) {
        $sql = "SELECT p.*, c.nom as categorie_nom FROM $tableName p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }

    public static function selectProduitById($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "SELECT * FROM $tableName WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        if ($result) { return mysqli_fetch_assoc($result); }
        return null;
    }

    public static function selectProduitByCodeBarres($tableName, $conn, $code) {
        $code = mysqli_real_escape_string($conn, $code);
        $sql = "SELECT p.*, c.nom as categorie_nom FROM $tableName p LEFT JOIN categories c ON p.categorie_id=c.id WHERE p.code_barres='$code' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($result) { return mysqli_fetch_assoc($result); }
        return null;
    }

    public static function updateProduit($produit, $tableName, $conn, $id) {
        $id = intval($id);
        $nom = mysqli_real_escape_string($conn, $produit->nom);
        $code = mysqli_real_escape_string($conn, $produit->code_barres);
        $prixAchat = floatval($produit->prix_achat);
        $prixVente = floatval($produit->prix_vente);
        $stock = intval($produit->stock);
        $seuil = intval($produit->seuil_alerte);
        $datePeremption = $produit->date_peremption ? "'" . mysqli_real_escape_string($conn, $produit->date_peremption) . "'" : "NULL";
        $image = mysqli_real_escape_string($conn, $produit->image);
        $categorieId = intval($produit->categorie_id);

        $sql = "UPDATE $tableName SET nom='$nom', code_barres='$code', prix_achat=$prixAchat, prix_vente=$prixVente, stock=$stock, seuil_alerte=$seuil, date_peremption=$datePeremption, image='$image', categorie_id=$categorieId WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Produit modifié avec succès.";
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
        }
    }

    public static function deleteProduit($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "DELETE FROM $tableName WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Produit supprim? avec succès.";
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
        }
    }

    // Générer un code-barres unique à 12 chiffres
    public static function genererCodeBarres($conn) {
        $ok = false;
        $code = '';
        while (!$ok) {
            $code = '';
            for ($i = 0; $i < 12; $i++) { $code .= strval(random_int(0, 9)); }
            $codeSafe = mysqli_real_escape_string($conn, $code);
            $res = mysqli_query($conn, "SELECT id FROM produits WHERE code_barres='$codeSafe' LIMIT 1");
            if ($res && mysqli_num_rows($res) == 0) { $ok = true; }
        }
        return $code;
    }

    public static function selectProduitsAlerte($conn) {
        $sql = "SELECT p.*, c.nom as categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id=c.id WHERE p.stock <= p.seuil_alerte ORDER BY p.stock ASC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }

    public static function selectProduitsPeremption($conn) {
        $sql = "SELECT p.*, c.nom as categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id=c.id WHERE p.date_peremption IS NOT NULL AND p.date_peremption <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY p.date_peremption ASC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) { while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; } }
        return $data;
    }
}
?>
