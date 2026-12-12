<?php
$totalRefs = count($produits);
$ruptures = array();
$faibles = array();
$perimes = array();
$valeurStock = 0;
$rayons = array();

foreach ($produits as $p) {
    $stock = intval($p['stock']);
    $seuil = intval($p['seuil_alerte']);
    $valeurStock += $stock * floatval($p['prix_achat']);

    if (!empty($p['categorie_nom'])) { $rayons[$p['categorie_nom']] = true; }
    if ($stock <= 0) { $ruptures[] = $p; }
    elseif ($stock <= $seuil) { $faibles[] = $p; }

    if (!empty($p['date_peremption'])) {
        $ts = strtotime($p['date_peremption']);
        $jours = (int) floor(($ts - strtotime(date('Y-m-d'))) / 86400);
        if ($jours <= 30) {
            $p['_jours'] = $jours;
            $perimes[] = $p;
        }
    }
}

$apercu = null;
foreach ($produits as $p) {
    if ($apercu === null && intval($p['stock']) > 0) { $apercu = $p; break; }
}
if ($apercu === null && $totalRefs > 0) { $apercu = $produits[0]; }
?>
<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Stock / Rayons</p>
        <h2 class="page-titre">L'étagère</h2>
        <p class="page-sous"><?php echo $totalRefs; ?> référence<?php echo $totalRefs > 1 ? 's' : ''; ?> · <?php echo count($rayons); ?> rayon<?php echo count($rayons) > 1 ? 's' : ''; ?> · valeur d'achat <?php echo number_format($valeurStock, 2, ',', ' '); ?> DH.</p>
    </div>
    <div class="page-actions">
        <span class="statut-live"><span class="point-live"></span> Réception ouverte</span>
        <a class="bouton bouton--sm" href="../../controllers/stock/etiquette_read.php">Étiquettes <span aria-hidden="true">→</span></a>
        <a class="bouton bouton--sm bouton--primaire" href="../../controllers/stock/produit_create.php">Nouveau produit</a>
    </div>
</div>

<section class="kpi-grid" aria-label="Chiffres du stock">
    <article class="kpi">
        <span class="kpi-idx">01</span>
        <p class="kpi-label">Références</p>
        <p class="kpi-num"><span data-count="<?php echo $totalRefs; ?>">0</span></p>
        <p class="kpi-note">Au catalogue produits</p>
    </article>
    <article class="kpi">
        <span class="kpi-idx">02</span>
        <p class="kpi-label">Ruptures</p>
        <p class="kpi-num"><span data-count="<?php echo count($ruptures); ?>">0</span></p>
        <p class="kpi-note">À réapprovisionner</p>
    </article>
    <article class="kpi">
        <span class="kpi-idx">03</span>
        <p class="kpi-label">Stock faible</p>
        <p class="kpi-num"><span data-count="<?php echo count($faibles); ?>">0</span></p>
        <p class="kpi-note">Sous le seuil d'alerte</p>
    </article>
    <article class="kpi">
        <span class="kpi-idx">04</span>
        <p class="kpi-label">Péremption</p>
        <p class="kpi-num"><span data-count="<?php echo count($perimes); ?>">0</span></p>
        <p class="kpi-note">Sous 30 jours</p>
    </article>
</section>

<div class="admin-grid admin-grid--stock">
    <section class="panel">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Inventaire</h3>
                <p class="panel-sous"><?php echo $totalRefs; ?> références · recherche et tri par rayon</p>
            </div>
            <span class="etat etat--pointille">Contrôle du jour</span>
        </header>

        <div class="panel-corps">
            <div class="stock-barre">
                <div class="stock-recherche">
                    <input class="champ" id="searchTable" type="search" placeholder="Rechercher un produit…" aria-label="Rechercher un produit (nom, code-barres)">
                    <button class="bouton" id="clearStockSearch" type="button">Effacer</button>
                </div>

                <div class="stock-filtres" aria-label="Filtrer par rayon">
                    <button class="bouton bouton--sm is-selected" type="button" data-stock-filter="all">Tous</button>
                    <?php foreach (array_keys($rayons) as $rayon) { ?>
                        <button class="bouton bouton--sm" type="button" data-stock-filter="<?php echo htmlspecialchars($rayon); ?>"><?php echo htmlspecialchars($rayon); ?></button>
                    <?php } ?>
                </div>
            </div>

            <div class="registre-wrap stock-table-wrap">
                <table class="registre registre--stock" id="dataTable">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Rayon</th>
                            <th>Stock</th>
                            <th>Prix / code</th>
                            <th>État</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $p) {
                            $stock = intval($p['stock']);
                            $seuil = intval($p['seuil_alerte']);
                            $cat = !empty($p['categorie_nom']) ? $p['categorie_nom'] : 'Sans rayon';

                            $jours = null;
                            if (!empty($p['date_peremption'])) {
                                $jours = (int) floor((strtotime($p['date_peremption']) - strtotime(date('Y-m-d'))) / 86400);
                            }

                            $remplis = 0;
                            if ($stock > 0) {
                                $base = max(1, $seuil);
                                $remplis = (int) ceil(($stock / $base) * 5);
                                if ($remplis > 10) { $remplis = 10; }
                                if ($remplis < 1) { $remplis = 1; }
                            }
                        ?>
                        <tr data-categorie="<?php echo htmlspecialchars($cat); ?>">
                            <td>
                                <div class="stock-prod">
                                    <span class="stock-prod__nom"><?php echo htmlspecialchars($p['nom']); ?></span>
                                    <span class="stock-prod__sku">REF-<?php echo str_pad(intval($p['id']), 4, '0', STR_PAD_LEFT); ?></span>
                                </div>
                            </td>
                            <td class="mono"><?php echo htmlspecialchars($cat); ?></td>
                            <td>
                                <div class="stock-jauge">
                                    <div class="jauge-blocs jauge-blocs--stamp jauge-blocs--sm" role="img" aria-label="<?php echo $remplis; ?> blocs sur 10">
                                        <?php for ($i = 1; $i <= 10; $i++) { ?><i class="<?php echo $i <= $remplis ? 'plein' : ''; ?>"></i><?php } ?>
                                    </div>
                                    <span class="jauge-legende"><?php echo $stock; ?> u.</span>
                                </div>
                            </td>
                            <td>
                                <div class="fiche-stock__prix">
                                    <b><?php echo number_format($p['prix_vente'], 2, ',', ' '); ?> DH</b>
                                    <span class="barcode" aria-hidden="true"></span>
                                </div>
                            </td>
                            <td>
                                <?php if ($stock <= 0) { ?>
                                    <span class="tampon tampon--sm tampon--encre tampon--plein">Rupture</span>
                                <?php } elseif ($jours !== null && $jours < 0) { ?>
                                    <span class="tampon tampon--sm tampon--plein">Périmé</span>
                                <?php } elseif ($jours !== null && $jours <= 30) { ?>
                                    <span class="tampon tampon--sm tampon--pointille">Périme bientôt</span>
                                <?php } elseif ($stock <= $seuil) { ?>
                                    <span class="tampon tampon--sm tampon--pointille">Stock faible</span>
                                <?php } else { ?>
                                    <span class="etat">En stock</span>
                                <?php } ?>
                                <?php if (!empty($p['date_peremption'])) { ?>
                                    <span class="stock-prod__sku" style="display:block;margin-top:3px;"><?php echo htmlspecialchars(date('d/m/Y', strtotime($p['date_peremption']))); ?></span>
                                <?php } ?>
                            </td>
                            <td class="actions">
                                <a class="bouton bouton--sm bouton--ligne" href="../../controllers/stock/produit_update.php?idUpdated=<?php echo intval($p['id']); ?>">Fiche</a>
                                <a class="bouton bouton--sm bouton--ligne" href="../../controllers/stock/produit_delete.php?idDeleted=<?php echo intval($p['id']); ?>" onclick="return confirm('Supprimer ce produit ?');" style="border-style:dashed;">Suppr.</a>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($totalRefs == 0) { ?>
                            <tr><td colspan="6"><div class="empty-state">Aucun produit au catalogue.</div></td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="panel-pied">
            Valeur du stock <b class="mono"><?php echo number_format($valeurStock, 2, ',', ' '); ?> DH</b> · mise à jour à <span data-clock>--:--:--</span>
        </footer>
    </section>

    <div class="stack">
        <section class="panel">
            <header class="panel-entete">
                <div>
                    <h3 class="panel-titre">Alertes</h3>
                    <p class="panel-sous">À traiter aujourd'hui</p>
                </div>
                <span class="tampon tampon--sm tampon--encre tampon--plein"><?php echo count($ruptures) + count($perimes); ?></span>
            </header>
            <div class="panel-corps">
                <p class="eyebrow">Ruptures · <?php echo count($ruptures); ?></p>
                <?php if (count($ruptures) == 0) { ?>
                    <p class="tiny mono muted">Aucune rupture.</p>
                <?php } else { ?>
                    <ol class="classement">
                        <?php $rang = 0; foreach (array_slice($ruptures, 0, 4) as $p) { $rang++; ?>
                            <li>
                                <span class="rang"><?php echo str_pad($rang, 2, '0', STR_PAD_LEFT); ?></span>
                                <span class="nom"><?php echo htmlspecialchars($p['nom']); ?><span class="meta"><?php echo htmlspecialchars($p['categorie_nom'] ? $p['categorie_nom'] : 'Sans rayon'); ?> · 0 en rayon</span></span>
                                <span class="val">0</span>
                            </li>
                        <?php } ?>
                    </ol>
                <?php } ?>

                <hr class="rule" style="margin:12px 0;">

                <p class="eyebrow">Péremptions · <?php echo count($perimes); ?></p>
                <?php if (count($perimes) == 0) { ?>
                    <p class="tiny mono muted">Aucune péremption sous 30 jours.</p>
                <?php } else { ?>
                    <ol class="classement">
                        <?php $rang = 0; foreach (array_slice($perimes, 0, 3) as $p) { $rang++; ?>
                            <li>
                                <span class="rang"><?php echo str_pad($rang, 2, '0', STR_PAD_LEFT); ?></span>
                                <span class="nom"><?php echo htmlspecialchars($p['nom']); ?><span class="meta"><?php echo htmlspecialchars($p['categorie_nom'] ? $p['categorie_nom'] : 'Sans rayon'); ?></span></span>
                                <span class="val"><?php echo date('d/m', strtotime($p['date_peremption'])); ?></span>
                            </li>
                        <?php } ?>
                    </ol>
                <?php } ?>
            </div>
            <footer class="panel-pied">Dernier contrôle à <span data-clock>--:--:--</span></footer>
        </section>

        <?php if ($apercu) { ?>
        <section class="panel">
            <header class="panel-entete">
                <div>
                    <h3 class="panel-titre">Étiquette rayon</h3>
                    <p class="panel-sous">Aperçu · 50 × 30 mm</p>
                </div>
                <span class="etat etat--pointille">À imprimer</span>
            </header>
            <div class="panel-corps">
                <div class="etiquette-rayon">
                    <span class="etiquette-rayon__nom"><?php echo htmlspecialchars($apercu['nom']); ?></span>
                    <span class="etiquette-rayon__prix"><?php echo number_format($apercu['prix_vente'], 2, ',', ' '); ?> <small>DH</small></span>
                    <span class="barcode" aria-hidden="true"></span>
                    <span class="etiquette-rayon__meta"><?php echo htmlspecialchars($apercu['categorie_nom'] ? $apercu['categorie_nom'] : 'Sans rayon'); ?> · REF-<?php echo str_pad(intval($apercu['id']), 4, '0', STR_PAD_LEFT); ?></span>
                </div>
            </div>
            <footer class="panel-pied">
                <a class="bouton bouton--sm bouton--bloc" href="../../controllers/stock/etiquette_read.php">Voir les étiquettes</a>
            </footer>
        </section>
        <?php } ?>

        <section class="panel panel--plat">
            <div class="panel-corps">
                <div class="cluster" style="justify-content: space-between;">
                    <div>
                        <p class="eyebrow">Contrôle du jour</p>
                        <p class="small"><b><?php echo date('d/m/Y'); ?></b> · <?php echo $totalRefs; ?> références</p>
                    </div>
                    <span class="tampon tampon--sm tampon--plein">Validé</span>
                </div>
                <p class="tiny mono muted" style="margin-top: 8px;">Valeur d'achat du stock · <?php echo number_format($valeurStock, 2, ',', ' '); ?> DH.</p>
            </div>
        </section>
    </div>
</div>

<?php include('../../includes/footer_stock.php'); ?>
