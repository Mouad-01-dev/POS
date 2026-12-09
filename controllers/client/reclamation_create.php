<?php
$roleAutorise = 'client';
include('../../includes/auth.php');
include('../../config/Connection.php');
include('../../models/client/Reclamation.php');

$errorMesage = ""; $successMesage = ""; $sujetValue=""; $messageValue="";
$connObj = new Connection(); $connObj->selectDatabase('sellio_db'); $conn = $connObj->conn;

if (isset($_POST['submit'])) {
    $sujetValue = trim($_POST['sujet']);
    $messageValue = trim($_POST['message']);
    if (empty($sujetValue) || empty($messageValue)) { $errorMesage = "All fields must be filled out!"; }
    else {
        Reclamation::insertReclamation($conn, $_SESSION['user_id'], $sujetValue, $messageValue);
        $successMesage = Reclamation::$successMsg; $errorMesage = Reclamation::$errorMsg;
        if ($successMesage != "") { $sujetValue=""; $messageValue=""; }
    }
}
include('../../views/client/reclamation_form.php');
?>
