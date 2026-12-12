<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Produit</p>
        <h2 class="page-titre"><?php echo (!empty($id)) ? 'Modifier un produit' : 'Ajouter un produit'; ?></h2>
        <p class="page-sous">Identité, prix, stock et seuil d'alerte.</p>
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
            <h3 class="panel-titre">Fiche produit</h3>
            <p class="panel-sous"><?php echo (!empty($id)) ? 'Mise à jour n° ' . intval($id) : 'Nouvelle référence'; ?></p>
        </div>
        <span class="etat etat--pointille">Étagère</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="" enctype="multipart/form-data">
            <?php if (!empty($id)) { ?>
                <input type="hidden" name="id" value="<?php echo intval($id); ?>">
            <?php } ?>

            <div class="form-grid form-grid--2">
                <div class="champ-groupe">
                    <label class="champ-label" for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="champ" value="<?php echo htmlspecialchars($nomValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="code_barres">Code-barres (12 chiffres)</label>
                    <input type="text" id="code_barres" name="code_barres" class="champ champ--mono" value="<?php echo htmlspecialchars($codeBarresValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="categorie_id">Catégorie</label>
                    <select name="categorie_id" id="categorie_id" class="champ" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($categories as $cat) { ?>
                            <option value="<?php echo intval($cat['id']); ?>" <?php if ($categorieIdValue == $cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['nom']); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="date_peremption">Date de péremption</label>
                    <input type="date" id="date_peremption" name="date_peremption" class="champ champ--mono" value="<?php echo htmlspecialchars($datePeremptionValue); ?>">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="prix_achat">Prix d'achat (DH)</label>
                    <input type="number" step="0.01" id="prix_achat" name="prix_achat" class="champ champ--mono" value="<?php echo htmlspecialchars($prixAchatValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="prix_vente">Prix de vente (DH)</label>
                    <input type="number" step="0.01" id="prix_vente" name="prix_vente" class="champ champ--mono" value="<?php echo htmlspecialchars($prixVenteValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" class="champ champ--mono" value="<?php echo htmlspecialchars($stockValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="seuil_alerte">Seuil d'alerte</label>
                    <input type="number" id="seuil_alerte" name="seuil_alerte" class="champ champ--mono" value="<?php echo htmlspecialchars($seuilAlerteValue); ?>" required>
                </div>
            </div>

            <div class="champ-groupe">
                <label class="champ-label" for="image">Image</label>
                <?php if (!empty($imageValue)) { ?>
                    <p class="champ-note">Image actuelle : <?php echo htmlspecialchars($imageValue); ?></p>
                <?php } ?>
                <input type="file" id="image" name="image" class="champ" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                <a href="../../controllers/stock/produit_read.php" class="bouton bouton--ligne">Retour</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_stock.php'); ?>
