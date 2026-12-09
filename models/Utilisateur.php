<?php
// models/Utilisateur.php
// Classe parente des utilisateurs (admin, stock, caissier, client)

class Utilisateur
{
    protected $id;
    protected $nom;
    protected $email;
    protected $motDePasse;
    protected $role;
    protected $actif;
    protected $tentatives;
    protected $derniereConnexion;
    protected $createdAt;

    // Constructeur simple
    public function __construct($donnees = array())
    {
        if (isset($donnees['id'])) { $this->id = $donnees['id']; }
        if (isset($donnees['nom'])) { $this->nom = $donnees['nom']; }
        if (isset($donnees['email'])) { $this->email = $donnees['email']; }
        if (isset($donnees['mot_de_passe'])) { $this->motDePasse = $donnees['mot_de_passe']; }
        if (isset($donnees['role'])) { $this->role = $donnees['role']; }
        if (isset($donnees['actif'])) { $this->actif = $donnees['actif']; }
        if (isset($donnees['tentatives'])) { $this->tentatives = $donnees['tentatives']; }
        if (isset($donnees['derniere_connexion'])) { $this->derniereConnexion = $donnees['derniere_connexion']; }
        if (isset($donnees['created_at'])) { $this->createdAt = $donnees['created_at']; }
    }

    // Getters simples
    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getEmail() { return $this->email; }
    public function getRole() { return $this->role; }
    public function getActif() { return $this->actif; }

    // Trouver un utilisateur par email
    public static function trouverParEmail($email)
    {
        $conn = Database::getConnexion();
        $sql = "SELECT * FROM utilisateurs WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $ligne = $result->fetch_assoc();
        $stmt->close();

        return $ligne ? $ligne : null;
    }

    // Trouver un utilisateur par ID
    public static function trouverParId($id)
    {
        $conn = Database::getConnexion();
        $sql = "SELECT * FROM utilisateurs WHERE id = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ligne = $result->fetch_assoc();
        $stmt->close();

        return $ligne ? $ligne : null;
    }

    // Mettre à jour les tentatives de connexion
    public static function mettreAJourTentatives($id, $tentatives)
    {
        $conn = Database::getConnexion();
        $sql = "UPDATE utilisateurs SET tentatives = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $tentatives, $id);
        $stmt->execute();
        $stmt->close();
    }

    // Bloquer le compte (actif = 0)
    public static function bloquerCompte($id)
    {
        $conn = Database::getConnexion();
        $sql = "UPDATE utilisateurs SET actif = 0, tentatives = 5 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }

    // Enregistrer la connexion réussie
    public static function enregistrerConnexion($id)
    {
        $conn = Database::getConnexion();
        $sql = "UPDATE utilisateurs SET tentatives = 0, derniere_connexion = NOW() WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}
