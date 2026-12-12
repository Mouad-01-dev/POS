<?php
// models/admin/Administrateur.php
include_once(__DIR__ . '/../Utilisateur.php');

class Administrateur extends Utilisateur {

    public function __construct($nom, $email, $mot_de_passe, $actif = 1, $tentatives = 0) {
        parent::__construct($nom, $email, $mot_de_passe, 'admin', $actif, $tentatives);
    }
}
?>
