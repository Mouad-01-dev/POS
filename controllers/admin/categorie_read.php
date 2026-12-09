<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Categorie.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$categories = Categorie::selectAllCategories('categories', $conn);
$errorMesage = Categorie::$errorMsg;
$successMesage = Categorie::$successMsg;

include('../../views/admin/categories.php');
?>
