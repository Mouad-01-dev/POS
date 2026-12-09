<?php
// install.php
// Script simple pour créer le premier administrateur.
// A SUPPRIMER après utilisation.

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';

$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $motDePasse = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

    if ($nom === '' || $email === '' || $motDePasse === '') {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Email invalide.';
    } else {
        $conn = Database::getConnexion();

        // Vérifier si un admin existe déjà
        $sqlCheck = "SELECT id FROM utilisateurs WHERE role = 'admin' LIMIT 1";
        $res = mysqli_query($conn, $sqlCheck);
        if ($res && mysqli_fetch_assoc($res)) {
            $erreur = 'Un administrateur existe déjà. Supprimez install.php.';
        } else {
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
            $role = 'admin';
            $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role, actif, tentatives, created_at) VALUES (?, ?, ?, ?, 1, 0, NOW())");
            $stmt->bind_param('ssss', $nom, $email, $hash, $role);
            if ($stmt->execute()) {
                $message = 'Administrateur créé avec succès. Supprimez maintenant le fichier install.php.';
            } else {
                $erreur = 'Erreur lors de la création : ' . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Sellio</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-light min-h-screen flex items-center justify-center" style="background:#F1F5F9;">
    <div class="bg-white p-8 rounded shadow w-full max-w-md">
        <h1 class="text-2xl font-bold mb-2" style="color:#0F172A;">Sellio - Installation</h1>
        <p class="mb-4 text-sm text-gray-600">Créer le premier administrateur. Supprimez ce fichier après.</p>

        <?php if ($erreur): ?>
            <div class="mb-4 p-3 rounded text-white" style="background:#dc2626;">
                <?php echo htmlspecialchars($erreur); ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="mb-4 p-3 rounded text-white" style="background:#16a34a;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <label class="block mb-2 text-sm">Nom</label>
            <input type="text" name="nom" class="w-full border p-2 rounded mb-4" required>

            <label class="block mb-2 text-sm">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded mb-4" required>

            <label class="block mb-2 text-sm">Mot de passe</label>
            <input type="password" name="mot_de_passe" class="w-full border p-2 rounded mb-4" required>

            <button type="submit" class="w-full text-white p-2 rounded" style="background:#2563EB;">
                Créer l'administrateur
            </button>
        </form>
    </div>
</body>
</html>
