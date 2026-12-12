<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Favoris</p>
        <h1 class="page-titre">Mes favoris</h1>
        <p class="page-sous">Les produits que vous gardez à portée de main.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($favoris); ?> produit<?php echo count($favoris) > 1 ? 's' : ''; ?></span>
        <a class="bouton bouton--sm" href="../../controllers/client/catalogue_read.php">Catalogue <span aria-hidden="true">→</span></a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h2 class="panel-titre">Liste des favoris</h2>
            <p class="panel-sous">Prix TTC · stock en temps réel</p>
        </div>
        <span class="etat etat--pointille">Sélection</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th style="text-align:right;">Prix</th>
                        <th>Stock</th>
                        <th class="actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($favoris) == 0) { ?>
                        <tr><td colspan="5"><div class="empty-state">Aucun favori. Ajoutez un produit depuis sa fiche.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($favoris as $f) { ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($f['nom']); ?></strong></td>
                            <td class="muted"><?php echo htmlspecialchars($f['categorie_nom']); ?></td>
                            <td class="prix"><?php echo number_format($f['prix_vente'], 2, ',', ' '); ?> DH</td>
                            <td>
                                <?php if (intval($f['stock']) > 0) { ?>
                                    <span class="etat etat--pointille">Disponible</span>
                                <?php } else { ?>
                                    <span class="tampon tampon--sm tampon--plein">Rupture</span>
                                <?php } ?>
                            </td>
                            <td class="actions">
                                <a class="bouton bouton--sm bouton--ligne" href="../../controllers/client/produit_detail.php?id=<?php echo intval($f['produit_id']); ?>">Voir</a>
                                <a class="bouton bouton--sm bouton--ligne" style="border-style:dashed;"
                                   href="../../controllers/client/favori_delete.php?produit_id=<?php echo intval($f['produit_id']); ?>"
                                   onclick="return confirm('Retirer des favoris ?');">Retirer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include('../../includes/footer_client.php'); ?>
