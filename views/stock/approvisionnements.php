<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Entrées</p>
        <h2 class="page-titre">Approvisionnements</h2>
        <p class="page-sous">Entrées de stock enregistrées par fournisseur.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($approvisionnements); ?> entrée<?php echo count($approvisionnements) > 1 ? 's' : ''; ?></span>
        <a href="../../controllers/stock/approvisionnement_create.php" class="bouton bouton--sm bouton--primaire">+ Nouvel approvisionnement</a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Registre des entrées</h3>
            <p class="panel-sous">Date, produit, fournisseur et montant d'achat</p>
        </div>
        <span class="etat etat--pointille">Stock</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Fournisseur</th>
                        <th>Gestionnaire</th>
                        <th style="text-align:right;">Quantité</th>
                        <th style="text-align:right;">Prix achat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($approvisionnements) == 0) { ?>
                        <tr><td colspan="6"><div class="empty-state">Aucun approvisionnement enregistré.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($approvisionnements as $a) { ?>
                        <tr>
                            <td class="mono"><?php echo htmlspecialchars($a['date_appro']); ?></td>
                            <td><strong><?php echo htmlspecialchars($a['produit_nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($a['fournisseur_nom']); ?></td>
                            <td class="muted"><?php echo htmlspecialchars($a['gestionnaire_nom']); ?></td>
                            <td class="prix"><?php echo intval($a['quantite']); ?></td>
                            <td class="prix"><?php echo number_format($a['prix_achat'], 2, ',', ' '); ?> DH</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre consulté à <span data-clock>--:--:--</span> · montants en dirhams</footer>
</section>

<?php include('../../includes/footer_stock.php'); ?>
