<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Achats</p>
        <h1 class="page-titre">Mes achats</h1>
        <p class="page-sous">Historique de vos tickets et de vos paiements.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($ventes); ?> achat<?php echo count($ventes) > 1 ? 's' : ''; ?></span>
        <a class="bouton bouton--sm" href="../../controllers/client/catalogue_read.php">Catalogue <span aria-hidden="true">→</span></a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h2 class="panel-titre">Journal des achats</h2>
            <p class="panel-sous">Un ticket par passage en caisse</p>
        </div>
        <span class="etat etat--pointille">Tickets</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Date</th>
                        <th style="text-align:right;">Total</th>
                        <th style="text-align:right;">Remise</th>
                        <th>Mode</th>
                        <th class="actions">Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ventes) == 0) { ?>
                        <tr><td colspan="6"><div class="empty-state">Aucun achat enregistré pour le moment.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($ventes as $v) { ?>
                        <tr>
                            <td class="idx">#<?php echo str_pad(intval($v['id']), 4, '0', STR_PAD_LEFT); ?></td>
                            <td class="mono"><?php echo htmlspecialchars($v['date_vente']); ?></td>
                            <td class="prix"><?php echo number_format($v['total'], 2, ',', ' '); ?> DH</td>
                            <td class="prix"><?php echo number_format($v['remise'], 2, ',', ' '); ?> DH</td>
                            <td><span class="etat etat--pointille"><?php echo htmlspecialchars($v['mode'] === 'carte' ? 'Carte' : 'Espèces'); ?></span></td>
                            <td class="actions">
                                <a class="bouton bouton--sm bouton--ligne" href="../../controllers/client/ticket.php?vente_id=<?php echo intval($v['id']); ?>" target="_blank">Voir ticket</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Historique consulté à <span data-clock>--:--:--</span> · montants en dirhams</footer>
</section>

<?php include('../../includes/footer_client.php'); ?>
