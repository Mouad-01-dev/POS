<?php include('../../includes/header_caissier.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Caisse / Après-vente</p>
        <h2 class="page-titre">Nouveau retour</h2>
        <p class="page-sous">Enregistrez le retour d'une vente et son motif.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/caissier/retour_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour au registre</a>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?><div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<section class="panel form-etroit">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Fiche retour</h3>
            <p class="panel-sous">Référence de la vente et raison</p>
        </div>
        <span class="tampon tampon--sm tampon--pointille">Retour</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="">
            <div class="champ-groupe">
                <label class="champ-label" for="vente_id">ID de la vente</label>
                <input type="number" id="vente_id" name="vente_id" class="champ champ--mono" value="<?php echo htmlspecialchars($venteIdValue); ?>" required>
            </div>

            <div class="champ-groupe">
                <label class="champ-label" for="motif">Motif du retour</label>
                <input type="text" id="motif" name="motif" class="champ" value="<?php echo htmlspecialchars($motifValue); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                <a href="../../controllers/caissier/retour_read.php" class="bouton bouton--ligne">Annuler</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_caissier.php'); ?>
