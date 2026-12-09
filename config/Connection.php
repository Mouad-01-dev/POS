<?php
class Connection {
    public $conn;

    function __construct() {
        // Connexion à MySQL (serveur local XAMPP/Laragon)
        $this->conn = mysqli_connect("localhost", "root", "", "sellio_db");
        if (!$this->conn) {
            // Si la base n'existe pas encore (première exécution de database.php)
            $this->conn = mysqli_connect("localhost", "root", "");
        }
        if (!$this->conn) {
            die("Erreur de connexion : " . mysqli_connect_error());
        }
    }

    function createDatabase($dbName) {
        $sql = "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
        mysqli_query($this->conn, $sql);
    }

    function selectDatabase($dbName) {
        mysqli_select_db($this->conn, $dbName);
    }

    function createTable($sql) {
        mysqli_query($this->conn, $sql);
    }
}
?>
