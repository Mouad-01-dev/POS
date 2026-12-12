<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Boutique / Catalogue</p>
        <h1 class="page-titre">Étiquettes du jour</h1>
        <p class="page-sous">Prix TTC · <?php echo count($produits); ?> référence<?php echo count($produits) > 1 ? 's' : ''; ?> disponible<?php echo count($produits) > 1 ? 's' : ''; ?>.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($produits); ?> produits</span>
        <a class="bouton bouton--sm" href="../../controllers/client/fidelite_read.php">Ma carte <span aria-hidden="true">→</span></a>
    </div>
</div>

<form method="get" action="" class="catalogue-filtres" aria-label="Filtrer le catalogue">
    <div class="champ-groupe">
        <label class="champ-label" for="q">Recherche</label>
        <input class="champ" type="search" id="q" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Nom ou code-barres…">
    </div>
    <div class="champ-groupe">
        <label class="champ-label" for="categorie_id">Catégorie</label>
        <select class="champ" id="categorie_id" name="categorie_id">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo intval($cat['id']); ?>" <?php if ($categorieId == intval($cat['id'])) echo 'selected'; ?>><?php echo htmlspecialchars($cat['nom']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="champ-groupe">
        <label class="champ-label" for="tri">Trier par</label>
        <select class="champ" id="tri" name="tri">
            <option value="nom" <?php if ($tri == 'nom') echo 'selected'; ?>>Nom</option>
            <option value="prix_asc" <?php if ($tri == 'prix_asc') echo 'selected'; ?>>Prix croissant</option>
            <option value="prix_desc" <?php if ($tri == 'prix_desc') echo 'selected'; ?>>Prix décroissant</option>
            <option value="nouveau" <?php if ($tri == 'nouveau') echo 'selected'; ?>>Nouveautés</option>
        </select>
    </div>
    <button type="submit" class="bouton bouton--primaire">
        Filtrer <span aria-hidden="true">→</span>
    </button>
</form>

<?php if (count($produits) == 0) { ?>
    <div class="panel">
        <div class="empty-state">
            <?php echo sellio_icon('package'); ?>
            <div>Aucun produit ne correspond à votre recherche.</div>
        </div>
    </div>
<?php } else { ?>
    <div class="etiquettes">
        <?php foreach ($produits as $p) { ?>
            <a class="etiquette" href="../../controllers/client/produit_detail.php?id=<?php echo intval($p['id']); ?>">
                <div class="etiquette__haut">
                    <span class="etiquette__nom"><?php echo htmlspecialchars($p['nom']); ?></span>
                    <?php if (intval($p['stock']) > 0) { ?>
                        <span class="etat etat--pointille">Stock</span>
                    <?php } else { ?>
                        <span class="tampon tampon--sm tampon--plein">Rupture</span>
                    <?php } ?>
                </div>
                <span class="etiquette__prix"><?php echo number_format($p['prix_vente'], 2, ',', ' '); ?> <small>DH</small></span>
                <span class="etiquette__meta">
                    <span><?php echo htmlspecialchars($p['categorie_nom'] ? $p['categorie_nom'] : 'Sans catégorie'); ?></span>
                    <span class="etoiles" aria-label="<?php echo $p['nb_avis'] > 0 ? number_format($p['note_moyenne'], 1, ',', ' ') . ' sur 5' : 'Aucun avis'; ?>">
                        <?php
                        $note = intval(round(floatval($p['note_moyenne'])));
                        echo str_repeat('★', max(0, $note));
                        if ($note < 5) { echo '<span>' . str_repeat('☆', 5 - $note) . '</span>'; }
                        ?>
                    </span>
                </span>
                <span class="etiquette__meta">
                    <span><?php echo htmlspecialchars($p['code_barres'] ? $p['code_barres'] : '—'); ?></span>
                </span>
                <span class="barcode" aria-hidden="true"></span>
            </a>
        <?php } ?>
    </div>
<?php } ?>

<p class="tiny mono muted" style="text-align:center; letter-spacing:.08em; margin-top:18px;">SELLIO · POINT DE VENTE · PRIX EN DIRHAMS · TVA INCLUSE</p>

<?php include('../../includes/footer_client.php'); ?>
