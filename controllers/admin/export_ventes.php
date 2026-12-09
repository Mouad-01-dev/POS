<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Exportation.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

ajouterJournal($conn, 'Export CSV', 'Export des ventes en CSV');
Exportation::exporterVentesCSV($conn);
?>
