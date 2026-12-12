<?php include('../../includes/header_caissier.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Caisse / Ouverture</p>
        <h2 class="page-titre">Ouvrir la caisse</h2>
        <p class="page-sous">Déclarez le fond de caisse pour démarrer la journée.</p>
    </div>
    <div class="page-actions">
        <span class="statut-live"><span class="point-live point-live--papier"></span> Caisse 01</span>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?><div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<?php if ($caisseOuverte) { ?>
    <section class="panel form-etroit">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Caisse déjà ouverte</h3>
                <p class="panel-sous">Ouverte le <?php echo htmlspecialchars($caisseOuverte['date_ouverture']); ?></p>
            </div>
            <span class="tampon tampon--sm tampon--plein">Ouverte</span>
        </header>
        <div class="panel-corps">
            <div class="pay-lignes" style="margin-top:0;">
                <div class="pay-line"><span>Fond initial</span><strong><?php echo number_format($caisseOuverte['fond_initial'], 2, ',', ' '); ?> DH</strong></div>
                <div class="pay-line"><span>Ouverture</span><strong><?php echo htmlspecialchars($caisseOuverte['date_ouverture']); ?></strong></div>
            </div>
            <div class="form-actions">
                <a href="../../controllers/caissier/vente.php" class="bouton bouton--primaire">Aller à la vente <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
<?php } else { ?>
    <section class="panel form-etroit">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Fond de caisse</h3>
                <p class="panel-sous">Montant en espèces disponible au départ</p>
            </div>
            <span class="etat etat--pointille">Espèces</span>
        </header>
        <div class="panel-corps">
            <form method="post" action="">
                <div class="champ-groupe">
                    <label class="champ-label" for="fond_initial">Fond initial (DH)</label>
                    <input type="number" step="0.01" min="0" id="fond_initial" name="fond_initial" class="champ champ--mono champ--lg"
                           value="<?php echo htmlspecialchars($fondValue); ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="submit" value="Ouvrir" class="bouton bouton--primaire">Ouvrir la caisse</button>
                </div>
            </form>
        </div>
    </section>
<?php } ?>

<?php include('../../includes/footer_caissier.php'); ?>
