<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Fournisseurs</p>
        <h2 class="page-titre">Fournisseurs</h2>
        <p class="page-sous">Carnet des partenaires et contacts du magasin.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($fournisseurs); ?> fournisseur<?php echo count($fournisseurs) > 1 ? 's' : ''; ?></span>
        <a href="../../controllers/stock/fournisseur_create.php" class="bouton bouton--sm bouton--primaire">+ Ajouter</a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Carnet d'adresses</h3>
            <p class="panel-sous">Nom, téléphone et adresse</p>
        </div>
        <span class="etat etat--pointille">Partenaires</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th class="actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($fournisseurs) == 0) { ?>
                        <tr><td colspan="5"><div class="empty-state">Aucun fournisseur enregistré.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($fournisseurs as $f) { ?>
                        <tr>
                            <td class="idx"><?php echo str_pad(intval($f['id']), 3, '0', STR_PAD_LEFT); ?></td>
                            <td><strong><?php echo htmlspecialchars($f['nom']); ?></strong></td>
                            <td class="mono"><?php echo htmlspecialchars($f['telephone']); ?></td>
                            <td class="muted"><?php echo htmlspecialchars($f['adresse']); ?></td>
                            <td class="actions">
                                <a href="../../controllers/stock/fournisseur_update.php?idUpdated=<?php echo intval($f['id']); ?>" class="bouton bouton--sm bouton--ligne">Modifier</a>
                                <a href="../../controllers/stock/fournisseur_delete.php?idDeleted=<?php echo intval($f['id']); ?>"
                                   onclick="return confirm('Supprimer ce fournisseur ?');"
                                   class="bouton bouton--sm bouton--ligne" style="border-style:dashed;">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include('../../includes/footer_stock.php'); ?>
