<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Sauvegarde.php');

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

$message = "";

if (isset($_POST['submit'])) {
    $sqlScript = Sauvegarde::sauvegarderBase($conn, 'sellio_db');

    // Sauvegarder dans un fichier local
    $nomFichier = 'sauvegarde_sellio_' . date('Ymd_His') . '.sql';
    $chemin = '../../assets/uploads/' . $nomFichier;
    file_put_contents($chemin, $sqlScript);

    ajouterJournal($conn, 'Sauvegarde base', 'Sauvegarde SQL g?n?r?e : ' . $nomFichier);

    // T?l?charger aussi le fichier
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . $nomFichier . '"');
    echo $sqlScript;
    exit;
}

include('../../views/admin/sauvegarde.php');
?>
