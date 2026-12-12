<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Mouvements</p>
        <h2 class="page-titre">Mouvements de stock</h2>
        <p class="page-sous">Historique des entrées, sorties et ajustements.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($mouvements); ?> mouvement<?php echo count($mouvements) > 1 ? 's' : ''; ?></span>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Journal des mouvements</h3>
            <p class="panel-sous">Date, produit, type et motif</p>
        </div>
        <span class="etat etat--pointille">Traçabilité</span>
    </header>

    <div class="panel-corps">
        <div class="cluster" style="margin-bottom:12px;">
            <input type="search" id="searchTable" class="champ" placeholder="Rechercher un mouvement…" aria-label="Rechercher un mouvement" style="max-width:360px;">
            <span class="tiny mono muted">Filtre instantané</span>
        </div>

        <div class="registre-wrap">
            <table class="registre" id="dataTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Code-barres</th>
                        <th>Type</th>
                        <th style="text-align:right;">Quantité</th>
                        <th>Motif</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($mouvements) == 0) { ?>
                        <tr><td colspan="6"><div class="empty-state">Aucun mouvement enregistré.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($mouvements as $m) {
                        $type = strtolower($m['type']);
                        if ($type === 'entree' || $type === 'entrée') { $typeLabel = 'Entrée'; }
                        elseif ($type === 'sortie') { $typeLabel = 'Sortie'; }
                        elseif ($type === 'ajustement') { $typeLabel = 'Ajustement'; }
                        else { $typeLabel = ucfirst($m['type']); }
                    ?>
                        <tr>
                            <td class="mono"><?php echo htmlspecialchars($m['date_mouvement']); ?></td>
                            <td><strong><?php echo htmlspecialchars($m['produit_nom']); ?></strong></td>
                            <td class="mono"><?php echo htmlspecialchars($m['code_barres']); ?></td>
                            <td><span class="etat etat--pointille"><?php echo htmlspecialchars($typeLabel); ?></span></td>
                            <td class="prix"><?php echo intval($m['quantite']); ?></td>
                            <td class="muted"><?php echo htmlspecialchars($m['motif']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Journal consulté à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_stock.php'); ?>
