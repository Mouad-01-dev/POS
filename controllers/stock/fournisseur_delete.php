<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Fournisseur.php');
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;
if (isset($_GET['idDeleted'])) { $id=intval($_GET['idDeleted']); Fournisseur::deleteFournisseur('fournisseurs',$conn,$id); ajouterJournal($conn,'Suppression fournisseur','Fournisseur ID '.$id); }
header("Location: fournisseur_read.php"); exit;
?>
