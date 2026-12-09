<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio - Connexion</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { primary: '#2563EB', dark: '#0F172A', light: '#F1F5F9' } } }
        }
    </script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="min-h-screen flex items-center justify-center" style="background-color:#F1F5F9;">
    <div class="w-full max-w-md p-6">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-3" style="background-color:#2563EB;">
                    <span class="text-white text-2xl font-bold">S</span>
                </div>
                <h1 class="text-2xl font-bold" style="color:#0F172A;">Sellio</h1>
                <p class="text-gray-500 text-sm">Connexion à votre espace</p>
            </div>

            <?php if (!empty($errorMesage)) { ?>
                <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;">
                    <?php echo htmlspecialchars($errorMesage); ?>
                </div>
            <?php } ?>

            <?php if (isset($_GET['expire'])) { ?>
                <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#f59e0b;">
                    Session expirée. Veuillez vous reconnecter.
                </div>
            <?php } ?>

            <form method="post" action="index.php">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1" style="color:#0F172A;">Email</label>
                    <input type="email" name="email" required
                           value="<?php echo htmlspecialchars($emailValue); ?>"
                           class="w-full border border-gray-300 rounded px-3 py-2"
                           placeholder="exemple@sellio.ma">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1" style="color:#0F172A;">Mot de passe</label>
                    <input type="password" name="password" required
                           class="w-full border border-gray-300 rounded px-3 py-2"
                           placeholder="Votre mot de passe">
                </div>

                <button type="submit" name="submit" value="Login"
                        class="w-full text-white font-medium py-2 px-4 rounded hover:opacity-90"
                        style="background-color:#2563EB;">
                    Se connecter
                </button>
            </form>

            <p class="mt-4 text-xs text-gray-500 text-center">
                Compte client ? <a href="controllers/inscription.php" style="color:#2563EB;">Créer un compte</a>
            </p>
        </div>
        <p class="text-center text-xs text-gray-400 mt-4">© <?php echo date('Y'); ?> Sellio - POS</p>
    </div>
</body>
</html>
