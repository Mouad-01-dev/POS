<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio — Connexion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui.js" defer></script>
</head>
<body class="auth-body">
<a class="skip-link" href="#formulaire">Aller au formulaire</a>

<div class="auth">
    <aside class="auth-side" aria-label="Informations du poste">
        <div class="auth-marque">
            <span class="logo-chip">
                <img class="logo-img" src="images/Sellio%20-%20Copy%20-%20Copy.png" alt="Sellio">
            </span>
            <span class="eyebrow">Point de vente · Casablanca</span>
        </div>

        <div class="auth-milieu">
            <p class="eyebrow" style="color: var(--paper-45);">
                <span class="point-live"></span> Poste prêt
            </p>
            <h1 class="auth-display">CAISSE<br><span>N°01</span></h1>
            <p class="auth-resume">Accès réservé à l’équipe du magasin. Identifiants requis pour ouvrir la session.</p>

            <div class="auth-fiche">
                <div class="auth-fiche-ligne"><span>Date</span><span data-date>--/--/----</span></div>
                <div class="auth-fiche-ligne"><span>Heure</span><span data-clock>--:--:--</span></div>
                <div class="auth-fiche-ligne"><span>Caisse</span><span>01 · Comptoir</span></div>
                <div class="auth-fiche-ligne"><span>Statut</span><span class="tampon tampon--papier tampon--pointille">En attente</span></div>
            </div>
        </div>

        <div>
            <div class="barcode" aria-hidden="true"></div>
            <div class="auth-side-pied">
                <span>Sellio POS · v2.4</span>
                <span>Ouvert 08:00 — 20:00</span>
            </div>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-carte">
            <div class="ticket auth-ticket">
                <div class="ticket-entete">
                    <div>
                        <p class="eyebrow">Accès personnel</p>
                        <h2>Entrer en caisse</h2>
                    </div>
                    <span class="tampon tampon--sm">N° 01</span>
                </div>

                <?php if (!empty($errorMesage)) { ?>
                    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
                <?php } ?>

                <?php if (isset($_GET['expire'])) { ?>
                    <div class="auth-alert warn" role="status">Session expirée. Veuillez vous reconnecter.</div>
                <?php } ?>

                <form class="auth-form" id="formulaire" action="index.php" method="post">
                    <div class="champ-groupe">
                        <label class="champ-label" for="email">Email ou numero de telephone</label>
                        <input class="champ" type="text" id="email" name="email"
                               value="<?php echo htmlspecialchars($emailValue); ?>"
                               autocomplete="username" placeholder="Email ou 06 12 34 56 78" required>
                    </div>

                    <div class="champ-groupe">
                        <label class="champ-label" for="password">Mot de passe</label>
                        <input class="champ" type="password" id="password" name="password"
                               autocomplete="current-password" placeholder="••••••••" required>
                    </div>
<br>
                    <button class="bouton bouton--primaire bouton--bloc bouton--lg" type="submit" name="submit" value="Login">
                        Ouvrir la session <span class="bouton__fleche" aria-hidden="true">→</span>
                    </button>
                </form>

                <div class="auth-pied">
                    <span>Pas de compte ?</span>
                    <a href="controllers/inscription.php">Créer un compte</a>
                </div>

                <div class="auth-code">
                    <div class="barcode barcode--fin" aria-hidden="true"></div>
                    <p class="tiny mono muted" style="letter-spacing:.08em;">SELLIO · POINT DE VENTE · <?php echo date('Y'); ?></p>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
