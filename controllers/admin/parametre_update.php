<?php
$roleAutorise = 'admin';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/admin/Parametre.php');

$errorMesage = "";
$successMesage = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Charger les paramètres
$param = Parametre::selectParametre('parametres', $conn);
$id = $param ? $param['id'] : 1;
$nomValue = $param ? $param['nom_magasin'] : '';
$adresseValue = $param ? $param['adresse'] : '';
$telephoneValue = $param ? $param['telephone'] : '';
$tvaValue = $param ? $param['taux_tva'] : '';
$deviseValue = $param ? $param['devise'] : 'DH';
$logoValue = $param ? $param['logo'] : '';

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom_magasin"]);
    $adresseValue = trim($_POST["adresse"]);
    $telephoneValue = trim($_POST["telephone"]);
    $tvaValue = $_POST["taux_tva"];
    $deviseValue = trim($_POST["devise"]);
    $logoValue = $param ? $param['logo'] : '';

    if (empty($nomValue) || empty($deviseValue)) {
        $errorMesage = "All fields must be filled out!";
    } else {
        // Upload logo (simple)
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $tmp = $_FILES['logo']['tmp_name'];
            $taille = getimagesize($tmp);
            if ($taille !== false) {
                $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                $nomFichier = 'logo_' . time() . '.' . $ext;
                $destination = '../../assets/uploads/' . $nomFichier;
                if (move_uploaded_file($tmp, $destination)) {
                    $logoValue = 'assets/uploads/' . $nomFichier;
                }
            } else {
                $errorMesage = "Le fichier logo n'est pas une image valide.";
            }
        }

        if ($errorMesage == "") {
            $p = new Parametre($nomValue, $adresseValue, $telephoneValue, $tvaValue, $deviseValue, $logoValue);
            Parametre::updateParametre($p, 'parametres', $conn, $id);
            $successMesage = Parametre::$successMsg;
            ajouterJournal($conn, 'Mise à jour paramètres', 'Paramètres du magasin modifiés');
        }
    }
}

include('../../views/admin/parametres.php');
?>
