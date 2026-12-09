<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio - Inscription</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: '#2563EB', dark: '#0F172A', light: '#F1F5F9' } } } }
    </script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="min-h-screen flex items-center justify-center" style="background-color:#F1F5F9;">
    <div class="w-full max-w-md p-6">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold" style="color:#0F172A;">Créer un compte client</h1>
                <p class="text-gray-500 text-sm">Sellio - Carte fidélité offerte</p>
            </div>

            <?php if (!empty($errorMesage)) { ?>
                <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;">
                    <?php echo htmlspecialchars($errorMesage); ?>
                </div>
            <?php } ?>

            <?php if (!empty($successMesage)) { ?>
                <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;">
                    <?php echo htmlspecialchars($successMesage); ?>
                </div>
            <?php } ?>

            <form method="post" action="inscription.php">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1" style="color:#0F172A;">Nom complet</label>
                    <input type="text" name="nom" required value="<?php echo htmlspecialchars($nomValue); ?>"
                           class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1" style="color:#0F172A;">Email</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($emailValue); ?>"
                           class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1" style="color:#0F172A;">Mot de passe</label>
                    <input type="password" name="password" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1" style="color:#0F172A;">Confirmer le mot de passe</label>
                    <input type="password" name="confirm_password" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <button type="submit" name="submit" value="Inscription"
                        class="w-full text-white font-medium py-2 px-4 rounded" style="background-color:#2563EB;">
                    S'inscrire
                </button>
            </form>

            <p class="mt-4 text-xs text-gray-500 text-center">
                Déjà un compte ? <a href="../index.php" style="color:#2563EB;">Se connecter</a>
            </p>
        </div>
    </div>
</body>
</html>
