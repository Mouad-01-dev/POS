<?php
$roleAutorise = 'stock';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/stock/Produit.php');

$errorMesage = ""; $successMesage = "";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

if (isset($_POST['submit'])) {
    if (isset($_FILES['csv']) && $_FILES['csv']['error'] == 0) {
        $file = fopen($_FILES['csv']['tmp_name'], 'r');
        $ligneNum = 0; $importes = 0;
        while (($data = fgetcsv($file, 1000, ',')) !== false) {
            $ligneNum++;
            if ($ligneNum == 1) { continue; } // entête
            // format: nom,code_barres,prix_achat,prix_vente,stock,seuil_alerte,date_peremption,categorie_id
            $nom = isset($data[0]) ? trim($data[0]) : '';
            $code = isset($data[1]) ? trim($data[1]) : '';
            $pa = isset($data[2]) ? floatval($data[2]) : 0;
            $pv = isset($data[3]) ? floatval($data[3]) : 0;
            $stock = isset($data[4]) ? intval($data[4]) : 0;
            $seuil = isset($data[5]) ? intval($data[5]) : 5;
            $peremption = isset($data[6]) ? trim($data[6]) : '';
            $catId = isset($data[7]) ? intval($data[7]) : 1;
            if ($nom == '') { continue; }
            if ($code == '') { $code = Produit::genererCodeBarres($conn); }
            $produit = new Produit($nom, $code, $pa, $pv, $stock, $seuil, $peremption, '', $catId);
            $newId = $produit->insertProduit('produits', $conn);
            if ($newId > 0) { $importes++; }
        }
        fclose($file);
        $successMesage = "$importes produit(s) import?(s).";
        ajouterJournal($conn, 'Import produits', $successMesage);
    } else {
        $errorMesage = "Fichier CSV invalide.";
    }
}
include('../../views/stock/produit_import.php');
?>
