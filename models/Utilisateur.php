<?php
// models/Utilisateur.php
// Classe parente des 4 acteurs (style TP)

class Utilisateur {
    public $id;
    public $nom;
    public $email;
    public $mot_de_passe;
    public $role;
    public $actif;
    public $tentatives;
    public $derniere_connexion;
    public $created_at;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($nom, $email, $mot_de_passe, $role, $actif = 1, $tentatives = 0) {
        $this->nom = $nom;
        $this->email = $email;
        $this->mot_de_passe = $mot_de_passe;
        $this->role = $role;
        $this->actif = $actif;
        $this->tentatives = $tentatives;
    }

    // Insérer un utilisateur
    public function insertUtilisateur($tableName, $conn) {
        $nom = mysqli_real_escape_string($conn, $this->nom);
        $email = mysqli_real_escape_string($conn, $this->email);
        $motDePasse = password_hash($this->mot_de_passe, PASSWORD_DEFAULT);
        $role = mysqli_real_escape_string($conn, $this->role);
        $actif = intval($this->actif);
        $tentatives = intval($this->tentatives);

        $sql = "INSERT INTO $tableName (nom, email, mot_de_passe, role, actif, tentatives, created_at)
                VALUES ('$nom', '$email', '$motDePasse', '$role', $actif, $tentatives, NOW())";

        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Utilisateur créé avec succès.";
            return mysqli_insert_id($conn);
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
            return 0;
        }
    }

    // Sélectionner tous les utilisateurs
    public static function selectAllUtilisateurs($tableName, $conn) {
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

    // Sélectionner un utilisateur par ID
    public static function selectUtilisateurById($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "SELECT * FROM $tableName WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    // Sélectionner un utilisateur par email
    public static function selectUtilisateurByEmail($tableName, $conn, $email) {
        $email = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT * FROM $tableName WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    // Mettre à jour un utilisateur (sans changer le mot de passe ici)
    public static function updateUtilisateur($utilisateur, $tableName, $conn, $id) {
        $id = intval($id);
        $nom = mysqli_real_escape_string($conn, $utilisateur->nom);
        $email = mysqli_real_escape_string($conn, $utilisateur->email);
        $role = mysqli_real_escape_string($conn, $utilisateur->role);
        $actif = intval($utilisateur->actif);

        $sql = "UPDATE $tableName SET nom='$nom', email='$email', role='$role', actif=$actif WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            self::$successMsg = "Utilisateur modifié avec succès.";
        } else {
            self::$errorMsg = "Erreur : " . mysqli_error($conn);
        }
    }

    // Réinitialiser le mot de passe
    public static function updatePassword($tableName, $conn, $id, $nouveauMotDePasse) {
        $id = intval($id);
        $hash = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);
        $sql = "UPDATE $tableName SET mot_de_passe='$hash', tentatives=0 WHERE id=$id";
        mysqli_query($conn, $sql);
    }

    // Activer / désactiver
    public static function setActif($tableName, $conn, $id, $actif) {
        $id = intval($id);
        $actif = intval($actif);
        $sql = "UPDATE $tableName SET actif=$actif WHERE id=$id";
        mysqli_query($conn, $sql);
    }

    // Gérer les tentatives de connexion
    public static function updateTentatives($tableName, $conn, $id, $tentatives) {
        $id = intval($id);
        $tentatives = intval($tentatives);
        $sql = "UPDATE $tableName SET tentatives=$tentatives WHERE id=$id";
        mysqli_query($conn, $sql);
    }

    public static function bloquerUtilisateur($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "UPDATE $tableName SET actif=0, tentatives=5 WHERE id=$id";
        mysqli_query($conn, $sql);
    }

    public static function enregistrerConnexion($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "UPDATE $tableName SET tentatives=0, derniere_connexion=NOW() WHERE id=$id";
        mysqli_query($conn, $sql);
    }

    // Supprimer un utilisateur
    public static function deleteUtilisateur($tableName, $conn, $id) {
        $id = intval($id);
        $sql = "DELETE FROM $tableName WHERE id=$id";
        mysqli_query($conn, $sql);
    }
}
?>
