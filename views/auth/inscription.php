<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio - Inscription client</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui.js" defer></script>
</head>
<body class="auth-body">
<a class="skip-link" href="#formulaire">Aller au formulaire</a>

<div class="auth">
    <aside class="auth-side" aria-label="Informations du club">
        <div class="auth-marque">
            <span class="logo-chip">
                <img class="logo-img" src="../images/Sellio%20-%20Copy%20-%20Copy.png" alt="Sellio">
            </span>
            <span class="eyebrow">Carte a tampons - Casablanca</span>
        </div>

        <div class="auth-milieu">
            <p class="eyebrow" style="color: var(--paper-45);">
                <span class="point-live"></span> Inscriptions ouvertes
            </p>
            <h1 class="auth-display">CLUB<br><span>SELLIO</span></h1>
            <p class="auth-resume">Creez votre compte client avec votre numero. Un SMS de confirmation vous sera envoye.</p>

            <div class="auth-fiche">
                <div class="auth-fiche-ligne"><span>Inscription</span><span>Numero + nom</span></div>
                <div class="auth-fiche-ligne"><span>Confirmation</span><span>Par SMS</span></div>
                <div class="auth-fiche-ligne"><span>Avantage</span><span>Carte offerte</span></div>
                <div class="auth-fiche-ligne"><span>Statut</span><span class="tampon tampon--papier tampon--pointille">Nouveau</span></div>
            </div>
        </div>

        <div>
            <div class="barcode" aria-hidden="true"></div>
            <div class="auth-side-pied">
                <span>Sellio POS - v2.4</span>
                <span>Donnees confidentielles</span>
            </div>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-carte">
            <div class="ticket auth-ticket">
                <div class="ticket-entete">
                    <div>
                        <p class="eyebrow">Nouveau membre</p>
                        <h2>Creer un compte client</h2>
                    </div>
                    <span class="tampon tampon--sm">Client</span>
                </div>

                <?php if (!empty($errorMesage)) { ?>
                    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
                <?php } ?>

                <?php if (!empty($successMesage)) { ?>
                    <div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div>
                <?php } ?>

                <form class="auth-form" id="formulaire" action="inscription.php" method="post">
                    <div class="champ-groupe">
                        <label class="champ-label" for="nom">Nom complet</label>
                        <input class="champ" type="text" id="nom" name="nom" required
                               value="<?php echo htmlspecialchars($nomValue); ?>"
                               placeholder="Prenom et nom" autocomplete="name">
                    </div>

                    <div class="champ-groupe">
                        <label class="champ-label" for="telephone">Numero de telephone</label>
                        <input class="champ" type="tel" id="telephone" name="telephone" required
                               value="<?php echo htmlspecialchars($telephoneValue); ?>"
                               placeholder="Ex: 06 12 34 56 78" autocomplete="tel">
                    </div>

                    <div class="champ-groupe">
                        <label class="champ-label" for="password">Mot de passe</label>
                        <input class="champ" type="password" id="password" name="password" required
                               placeholder="Choisissez un mot de passe" autocomplete="new-password">
                    </div>

                    <div class="champ-groupe">
                        <label class="champ-label" for="confirm_password">Confirmer le mot de passe</label>
                        <input class="champ" type="password" id="confirm_password" name="confirm_password" required
                               placeholder="Retapez le mot de passe" autocomplete="new-password">
                    </div>
                    <br>
                    <button class="bouton bouton--primaire bouton--bloc bouton--lg" type="submit" name="submit" value="Inscription">
                        Creer mon compte <span class="bouton__fleche" aria-hidden="true">-></span>
                    </button>
                </form>

                <div class="auth-pied">
                    <span>Deja un compte ?</span>
                    <a href="../index.php">Se connecter</a>
                </div>

                <div class="auth-code">
                    <div class="barcode barcode--fin" aria-hidden="true"></div>
                    <p class="tiny mono muted" style="letter-spacing:.08em;">SELLIO - CARTE A TAMPONS - <?php echo date('Y'); ?></p>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
