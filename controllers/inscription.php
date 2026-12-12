<?php
// controllers/inscription.php
// Inscription d'un client (style TP) - par numéro de téléphone + SMS

session_start();

include(__DIR__ . '/../config/Connection.php');
include(__DIR__ . '/../models/Utilisateur.php');

$errorMesage = "";
$successMesage = "";
$nomValue = "";
$telephoneValue = "";

$connObj = new Connection();
$connObj->selectDatabase('sellio_db');
$conn = $connObj->conn;

// Envoi SMS via httpSMS (https://github.com/NdoleStudio/httpsms) si configure.
// Config (variables d'environnement):
//   SELLIO_HTTPSMS_API_KEY  = cle API httpSMS (x-api-key)
//   SELLIO_HTTPSMS_FROM     = numero de telephone expediteur (celui du telephone Android)
// Fallback: log local en dev (storage/sms.log) si non configure.
function envoyerSmsInscription($telephone, $nom, $motDePasse) {
    $message = "Sellio: bonjour $nom, votre compte client est cree. Mot de passe: $motDePasse";

    $apiKey = getenv('SELLIO_HTTPSMS_API_KEY');
    $from = getenv('SELLIO_HTTPSMS_FROM');

    if ($apiKey && $from) {
        $payload = json_encode(array(
            'from' => $from,
            'to' => $telephone,
            'content' => $message
        ));

        if (function_exists('curl_init')) {
            $ch = curl_init('https://api.httpsms.com/v1/messages/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'x-api-key: ' . $apiKey,
                'Content-Type: application/json',
                'Accept: application/json'
            ));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($response !== false && $httpCode >= 200 && $httpCode < 300) {
                return true;
            }
            // Echec API: on log l'erreur puis on tombe en fallback
            $logDir = __DIR__ . '/../storage';
            if (!is_dir($logDir)) { @mkdir($logDir, 0777, true); }
            @file_put_contents($logDir . '/sms.log', date('Y-m-d H:i:s') . " | ERREUR httpSMS ($httpCode) $curlErr | TO: $telephone | $message\n", FILE_APPEND);
            return false;
        }

        // Fallback sans cURL: file_get_contents
        $ctx = stream_context_create(array('http' => array(
            'method' => 'POST',
            'header' => "x-api-key: $apiKey\r\nContent-Type: application/json\r\nAccept: application/json\r\n",
            'content' => $payload,
            'timeout' => 10,
            'ignore_errors' => true
        )));
        $response = @file_get_contents('https://api.httpsms.com/v1/messages/send', false, $ctx);
        if ($response !== false && isset($http_response_header[0]) && strpos($http_response_header[0], '200') !== false) {
            return true;
        }
        return false;
    }

    // Mode dev / fallback: journaliser le SMS localement (aucun envoi reel)
    $logDir = __DIR__ . '/../storage';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0777, true);
    }
    $line = date('Y-m-d H:i:s') . " | TO: $telephone | $message\n";
    @file_put_contents($logDir . '/sms.log', $line, FILE_APPEND);
    return true;
}

if (isset($_POST["submit"])) {
    $nomValue = trim($_POST["nom"]);
    $telephoneValue = trim($_POST["telephone"]);
    $passwordValue = $_POST["password"];
    $confirmValue = $_POST["confirm_password"];

    // Normaliser le numero (supporte 0XXXXXXXXX local Maroc et format +212...)
    $telephoneNorm = Utilisateur::normaliserTelephone($telephoneValue);

    if (empty($nomValue) || empty($telephoneNorm) || empty($passwordValue) || empty($confirmValue)) {
        $errorMesage = "Tous les champs sont obligatoires.";
    } else if (!preg_match('/^\+212[5-7][0-9]{8}$/', $telephoneNorm) && !preg_match('/^\+?[0-9]{8,15}$/', $telephoneNorm)) {
        $errorMesage = "Numero de telephone invalide. Exemple: 0775984981 ou +212775984981.";
    } else if (strlen($passwordValue) < 4) {
        $errorMesage = "Le mot de passe doit contenir au moins 4 caracteres.";
    } else if ($passwordValue != $confirmValue) {
        $errorMesage = "Les mots de passe ne correspondent pas.";
    } else {
        // Verifier si le numero existe deja
        $existe = Utilisateur::selectUtilisateurByTelephone('utilisateurs', $conn, $telephoneNorm);
        if ($existe != null) {
            $errorMesage = "Ce numero est deja utilise.";
        } else {
            // Email technique interne (le login principal reste email dans le systeme existant)
            $emailGen = 'tel_' . preg_replace('/[^0-9]/', '', $telephoneNorm) . '@client.sellio.local';

            $client = new Utilisateur($nomValue, $emailGen, $passwordValue, 'client', 1, 0, $telephoneNorm);
            $newId = $client->insertUtilisateur('utilisateurs', $conn);

            if ($newId > 0) {
                // Creer la carte de fidelite
                $codeCarte = 'FID' . str_pad($newId, 9, '0', STR_PAD_LEFT);
                $codeCarte = mysqli_real_escape_string($conn, $codeCarte);
                $clientId = intval($newId);
                $sqlCarte = "INSERT INTO cartes_fidelite (client_id, code_carte, points, niveau) VALUES ($clientId, '$codeCarte', 0, 'Bronze')";
                mysqli_query($conn, $sqlCarte);

                $smsOk = envoyerSmsInscription($telephoneNorm, $nomValue, $passwordValue);
                if ($smsOk) {
                    $successMesage = "Compte cree avec succes. Un SMS de confirmation a ete envoye au $telephoneNorm.";
                } else {
                    $successMesage = "Compte cree avec succes, mais l'envoi du SMS a echoue.";
                }
                $nomValue = "";
                $telephoneValue = "";
            } else {
                $errorMesage = "Erreur lors de l'inscription : " . Utilisateur::$errorMsg;
            }
        }
    }
}

include(__DIR__ . '/../views/auth/inscription.php');
?>
