<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Fournisseur</p>
        <h2 class="page-titre"><?php echo (!empty($id)) ? 'Modifier un fournisseur' : 'Ajouter un fournisseur'; ?></h2>
        <p class="page-sous">Coordonnées du partenaire.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/stock/fournisseur_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour au carnet</a>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>
<?php if (!empty($successMesage)) { ?>
    <div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<section class="panel form-large">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Fiche fournisseur</h3>
            <p class="panel-sous"><?php echo (!empty($id)) ? 'Mise à jour n° ' . intval($id) : 'Nouveau partenaire'; ?></p>
        </div>
        <span class="etat etat--pointille">Contact</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="">
            <?php if (!empty($id)) { ?>
                <input type="hidden" name="id" value="<?php echo intval($id); ?>">
            <?php } ?>

            <div class="champ-groupe">
                <label class="champ-label" for="nom">Nom</label>
                <input type="text" id="nom" name="nom" class="champ" value="<?php echo htmlspecialchars($nomValue); ?>" required>
            </div>

            <div class="form-grid form-grid--2">
                <div class="champ-groupe">
                    <label class="champ-label" for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" class="champ champ--mono" value="<?php echo htmlspecialchars($telephoneValue); ?>">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" class="champ" value="<?php echo htmlspecialchars($adresseValue); ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                <a href="../../controllers/stock/fournisseur_read.php" class="bouton bouton--ligne">Retour</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_stock.php'); ?>
