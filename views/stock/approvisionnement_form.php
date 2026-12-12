<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Entrée</p>
        <h2 class="page-titre">Nouvel approvisionnement</h2>
        <p class="page-sous">Enregistrez une entrée de stock et son prix d'achat.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/stock/approvisionnement_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour au registre</a>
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
            <h3 class="panel-titre">Fiche d'entrée</h3>
            <p class="panel-sous">Produit, fournisseur, quantité et prix</p>
        </div>
        <span class="etat etat--pointille">Entrée</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="">
            <div class="form-grid form-grid--2">
                <div class="champ-groupe">
                    <label class="champ-label" for="produit_id">Produit</label>
                    <select name="produit_id" id="produit_id" class="champ" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($produits as $p) { ?>
                            <option value="<?php echo intval($p['id']); ?>" <?php if ($produitIdValue == $p['id']) echo 'selected'; ?>><?php echo htmlspecialchars($p['nom'] . ' (' . $p['code_barres'] . ')'); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="fournisseur_id">Fournisseur</label>
                    <select name="fournisseur_id" id="fournisseur_id" class="champ" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($fournisseurs as $f) { ?>
                            <option value="<?php echo intval($f['id']); ?>" <?php if ($fournisseurIdValue == $f['id']) echo 'selected'; ?>><?php echo htmlspecialchars($f['nom']); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="quantite">Quantité</label>
                    <input type="number" id="quantite" name="quantite" min="1" class="champ champ--mono" value="<?php echo htmlspecialchars($quantiteValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="prix_achat">Prix d'achat unitaire (DH)</label>
                    <input type="number" step="0.01" id="prix_achat" name="prix_achat" class="champ champ--mono" value="<?php echo htmlspecialchars($prixAchatValue); ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                <a href="../../controllers/stock/approvisionnement_read.php" class="bouton bouton--ligne">Retour</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_stock.php'); ?>
