<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Inventaire</p>
        <h2 class="page-titre">Inventaire</h2>
        <p class="page-sous">Comparaison entre stock théorique et stock réel compté.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($inventaires); ?> contrôle<?php echo count($inventaires) > 1 ? 's' : ''; ?></span>
        <a href="../../controllers/stock/inventaire_create.php" class="bouton bouton--sm bouton--primaire">+ Nouvel inventaire</a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Registre des comptages</h3>
            <p class="panel-sous">Théorique, réel et écart constaté</p>
        </div>
        <span class="etat etat--pointille">Contrôle</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Code-barres</th>
                        <th style="text-align:right;">Théorique</th>
                        <th style="text-align:right;">Réel</th>
                        <th style="text-align:right;">Écart</th>
                        <th>Gestionnaire</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($inventaires) == 0) { ?>
                        <tr><td colspan="7"><div class="empty-state">Aucun inventaire enregistré.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($inventaires as $i) {
                        $ecart = intval($i['ecart']);
                    ?>
                        <tr>
                            <td class="mono"><?php echo htmlspecialchars($i['date_inventaire']); ?></td>
                            <td><strong><?php echo htmlspecialchars($i['produit_nom']); ?></strong></td>
                            <td class="mono"><?php echo htmlspecialchars($i['code_barres']); ?></td>
                            <td class="prix"><?php echo intval($i['stock_theorique']); ?></td>
                            <td class="prix"><?php echo intval($i['stock_reel']); ?></td>
                            <td class="prix">
                                <?php if ($ecart === 0) { ?>
                                    <span class="etat etat--pointille">Conforme</span>
                                <?php } else { ?>
                                    <span class="tampon tampon--sm tampon--pointille"><?php echo ($ecart > 0 ? '+' : '') . $ecart; ?></span>
                                <?php } ?>
                            </td>
                            <td class="muted"><?php echo htmlspecialchars($i['gestionnaire_nom']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre consulté à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_stock.php'); ?>
