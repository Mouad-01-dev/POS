<?php
// models/admin/Journal.php

class Journal {
    public $utilisateur_id;
    public $action;
    public $details;
    public $ip;

    public static $errorMsg = "";
    public static $successMsg = "";

    public function __construct($utilisateur_id, $action, $details, $ip) {
        $this->utilisateur_id = $utilisateur_id;
        $this->action = $action;
        $this->details = $details;
        $this->ip = $ip;
    }

    public function insertJournal($tableName, $conn) {
        $utilisateurId = intval($this->utilisateur_id);
        $action = mysqli_real_escape_string($conn, $this->action);
        $details = mysqli_real_escape_string($conn, $this->details);
        $ip = mysqli_real_escape_string($conn, $this->ip);

        $sql = "INSERT INTO $tableName (utilisateur_id, action, details, ip, date_action)
                VALUES ($utilisateurId, '$action', '$details', '$ip', NOW())";
        mysqli_query($conn, $sql);
    }

    public static function selectAllJournaux($tableName, $conn) {
        $sql = "SELECT j.*, u.nom as utilisateur_nom
                FROM $tableName j
                LEFT JOIN utilisateurs u ON j.utilisateur_id = u.id
                ORDER BY j.date_action DESC
                LIMIT 200";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }
}
?>
