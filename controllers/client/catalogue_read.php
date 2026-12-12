<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');

$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

$categorieId = isset($_GET['categorie_id']) ? intval($_GET['categorie_id']) : 0;
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'nom';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$where = "WHERE 1=1";
if ($categorieId > 0) { $where .= " AND p.categorie_id=" . $categorieId; }
if ($q !== '') { $qSafe = mysqli_real_escape_string($conn, $q); $where .= " AND (p.nom LIKE '%$qSafe%' OR p.code_barres LIKE '%$qSafe%')"; }

$order = "ORDER BY p.nom ASC";
if ($tri == 'prix_asc') $order = "ORDER BY p.prix_vente ASC";
if ($tri == 'prix_desc') $order = "ORDER BY p.prix_vente DESC";
if ($tri == 'nouveau') $order = "ORDER BY p.id DESC";

$sql = "SELECT p.*, c.nom as categorie_nom, COALESCE(a.note_moyenne, 0) as note_moyenne, COALESCE(a.nb_avis, 0) as nb_avis FROM produits p LEFT JOIN categories c ON p.categorie_id=c.id LEFT JOIN (SELECT produit_id, AVG(note) as note_moyenne, COUNT(*) as nb_avis FROM avis GROUP BY produit_id) a ON a.produit_id=p.id $where $order";
$res = mysqli_query($conn, $sql);
$produits = array(); if ($res) { while($row=mysqli_fetch_assoc($res)) { $produits[]=$row; } }

$categories = array(); $rc = mysqli_query($conn, "SELECT * FROM categories ORDER BY nom"); if($rc){ while($row=mysqli_fetch_assoc($rc)){ $categories[]=$row; } }

include('../../views/client/catalogue.php');
?>
