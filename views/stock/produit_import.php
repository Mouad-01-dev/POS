<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Import</p>
        <h2 class="page-titre">Importer des produits</h2>
        <p class="page-sous">Ajout en masse de références depuis un fichier CSV.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/stock/produit_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour aux produits</a>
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
            <h3 class="panel-titre">Fichier CSV</h3>
            <p class="panel-sous">Séparateur virgule · une ligne par produit</p>
        </div>
        <span class="etat etat--pointille">Import</span>
    </header>

    <div class="panel-corps">
        <p class="champ-note mono" style="margin-bottom:14px;">
            nom, code_barres, prix_achat, prix_vente, stock, seuil_alerte, date_peremption, categorie_id
        </p>

        <form method="post" action="" enctype="multipart/form-data">
            <div class="champ-groupe">
                <label class="champ-label" for="csv">Fichier CSV</label>
                <input type="file" id="csv" name="csv" class="champ" accept=".csv" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Importer" class="bouton bouton--primaire">Importer</button>
                <a href="../../controllers/stock/produit_read.php" class="bouton bouton--ligne">Retour</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_stock.php'); ?>
