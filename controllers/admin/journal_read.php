<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Journal.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$journaux = Journal::selectAllJournaux('journal', $conn);

include('../../views/admin/journal.php');
?>
