<?php include('../../includes/header_caissier.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Caisse / Fermeture</p>
        <h2 class="page-titre">Fermer la caisse</h2>
        <p class="page-sous">Comptez l'espèces en caisse et déclarez le montant réel.</p>
    </div>
    <div class="page-actions">
        <span class="statut-live"><span class="point-live point-live--papier"></span> Caisse 01</span>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?><div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<?php if ($caisseOuverte) {
    $theorique = floatval($caisseOuverte['fond_initial']) + $totalVentes;
?>
    <div class="duo-grid" style="max-width:1000px;">
        <section class="panel">
            <header class="panel-entete">
                <div>
                    <h3 class="panel-titre">Théorique</h3>
                    <p class="panel-sous">Ouverte le <?php echo htmlspecialchars($caisseOuverte['date_ouverture']); ?></p>
                </div>
                <span class="etat etat--pointille">Contrôle</span>
            </header>
            <div class="panel-corps">
                <div class="pay-lignes" style="margin-top:0;">
                    <div class="pay-line"><span>Fond initial</span><strong><?php echo number_format($caisseOuverte['fond_initial'], 2, ',', ' '); ?> DH</strong></div>
                    <div class="pay-line"><span>Total ventes</span><strong><?php echo number_format($totalVentes, 2, ',', ' '); ?> DH</strong></div>
                </div>
                <div class="ticket-total">
                    <span class="ticket-total__label">Théorique</span>
                    <span class="ticket-total__valeur" style="font-size:1.9rem;"><?php echo number_format($theorique, 2, ',', ' '); ?> <small>DH</small></span>
                </div>
            </div>
        </section>

        <section class="panel">
            <header class="panel-entete">
                <div>
                    <h3 class="panel-titre">Comptage réel</h3>
                    <p class="panel-sous">Montant physique compté</p>
                </div>
                <span class="tampon tampon--sm tampon--pointille">Espèces</span>
            </header>
            <div class="panel-corps">
                <form method="post" action="">
                    <div class="champ-groupe">
                        <label class="champ-label" for="montant_reel">Montant réel compté (DH)</label>
                        <input type="number" step="0.01" min="0" id="montant_reel" name="montant_reel" class="champ champ--mono champ--lg"
                               value="<?php echo htmlspecialchars($montantReelValue); ?>" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="submit" value="Fermer" class="bouton bouton--primaire"
                                onclick="return confirm('Confirmer la fermeture de caisse ?');">Fermer la caisse</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
<?php } else { ?>
    <section class="panel form-etroit">
        <div class="panel-corps">
            <div class="empty-state">
                <p class="eyebrow">Aucune caisse</p>
                <p>Aucune caisse n'est ouverte pour le moment.</p>
                <a href="../../controllers/caissier/caisse_ouvrir.php" class="bouton bouton--sm bouton--ligne">Ouvrir une caisse</a>
            </div>
        </div>
    </section>
<?php } ?>

<?php include('../../includes/footer_caissier.php'); ?>
