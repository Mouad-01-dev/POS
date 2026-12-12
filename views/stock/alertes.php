<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Alertes</p>
        <h2 class="page-titre">Alertes stock</h2>
        <p class="page-sous">Ruptures, stocks faibles et produits proches de la péremption.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--plein"><?php echo count($ruptures); ?> alerte<?php echo count($ruptures) > 1 ? 's' : ''; ?></span>
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($peremptions); ?> péremption<?php echo count($peremptions) > 1 ? 's' : ''; ?></span>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Rupture / stock faible</h3>
            <p class="panel-sous">Produits dont le stock atteint le seuil d'alerte</p>
        </div>
        <span class="etat etat--pointille">Réapprovisionner</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Code-barres</th>
                        <th>Niveau</th>
                        <th style="text-align:right;">Stock</th>
                        <th style="text-align:right;">Seuil</th>
                        <th>Catégorie</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ruptures) == 0) { ?>
                        <tr><td colspan="6"><div class="empty-state">Aucune alerte de stock.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($ruptures as $p) {
                        $stock = intval($p['stock']);
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($p['nom']); ?></strong></td>
                            <td class="mono"><?php echo htmlspecialchars($p['code_barres']); ?></td>
                            <td>
                                <div class="jauge-blocs jauge-blocs--sm" role="img" aria-label="<?php echo $stock; ?> unités en stock">
                                    <?php for ($i = 1; $i <= 10; $i++) { ?><i class="<?php echo $i <= $stock ? 'plein' : ''; ?>"></i><?php } ?>
                                </div>
                            </td>
                            <td class="prix">
                                <?php if ($stock <= 0) { ?>
                                    <span class="tampon tampon--sm tampon--plein">Rupture</span>
                                <?php } else { ?>
                                    <?php echo $stock; ?>
                                <?php } ?>
                            </td>
                            <td class="prix"><?php echo intval($p['seuil_alerte']); ?></td>
                            <td class="muted"><?php echo htmlspecialchars($p['categorie_nom'] ? $p['categorie_nom'] : 'Sans catégorie'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Péremption proche · 7 jours</h3>
            <p class="panel-sous">À retirer ou à solder en priorité</p>
        </div>
        <span class="tampon tampon--sm tampon--pointille">Périmé bientôt</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Code-barres</th>
                        <th>Date péremption</th>
                        <th style="text-align:right;">Stock</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($peremptions) == 0) { ?>
                        <tr><td colspan="5"><div class="empty-state">Aucun produit bientôt périmé.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($peremptions as $p) {
                        $jours = (int) floor((strtotime($p['date_peremption']) - strtotime(date('Y-m-d'))) / 86400);
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($p['nom']); ?></strong></td>
                            <td class="mono"><?php echo htmlspecialchars($p['code_barres']); ?></td>
                            <td class="mono"><?php echo htmlspecialchars($p['date_peremption']); ?></td>
                            <td class="prix"><?php echo intval($p['stock']); ?></td>
                            <td>
                                <?php if ($jours < 0) { ?>
                                    <span class="tampon tampon--sm tampon--plein">Périmé</span>
                                <?php } else { ?>
                                    <span class="tampon tampon--sm tampon--pointille"><?php echo $jours === 0 ? "Aujourd'hui" : 'J-' . $jours; ?></span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Contrôle effectué à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_stock.php'); ?>
