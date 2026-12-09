<?php
// core/Database.php
// Classe simple pour la connexion MySQL avec mysqli

class Database
{
    private static $connexion = null;

    // Retourne la connexion mysqli (unique)
    public static function getConnexion()
    {
        if (self::$connexion === null) {
            self::$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if (!self::$connexion) {
                die('Erreur de connexion à la base de données : ' . mysqli_connect_error());
            }

            // Encodage UTF-8
            mysqli_set_charset(self::$connexion, 'utf8mb4');
        }

        return self::$connexion;
    }
}
