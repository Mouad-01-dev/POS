<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Catalogue</p>
        <h2 class="page-titre"><?php echo (!empty($id)) ? 'Modifier une catégorie' : 'Ajouter une catégorie'; ?></h2>
        <p class="page-sous">Nom et description du rayon.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/admin/categorie_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour au registre</a>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>
<?php if (!empty($successMesage)) { ?>
    <div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<section class="panel form-etroit">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Fiche catégorie</h3>
            <p class="panel-sous"><?php echo (!empty($id)) ? 'Mise à jour n° ' . intval($id) : 'Nouveau rayon'; ?></p>
        </div>
        <span class="tampon tampon--sm tampon--pointille">Rayon</span>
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

            <div class="champ-groupe">
                <label class="champ-label" for="description">Description</label>
                <textarea id="description" name="description" class="champ" rows="3"><?php echo htmlspecialchars($descriptionValue); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                <a href="../../controllers/admin/categorie_read.php" class="bouton bouton--ligne">Annuler</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_admin.php'); ?>
