<?php include('../../includes/header_caissier.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Caisse / Historique</p>
        <h2 class="page-titre">Historique des ventes</h2>
        <p class="page-sous">Tickets encaissés à ce poste.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($ventes); ?> tickets</span>
        <a href="../../controllers/caissier/vente.php" class="bouton bouton--sm bouton--primaire">Nouvelle vente</a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Journal de caisse</h3>
            <p class="panel-sous">Un ticket par vente · consultation et réimpression</p>
        </div>
        <span class="etat etat--pointille">Session</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th style="text-align:right;">Total</th>
                        <th style="text-align:right;">Remise</th>
                        <th class="actions">Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ventes) == 0) { ?>
                        <tr><td colspan="6"><div class="empty-state">Aucune vente sur cette session.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($ventes as $v) { ?>
                    <tr>
                        <td class="idx">#<?php echo str_pad(intval($v['id']), 4, '0', STR_PAD_LEFT); ?></td>
                        <td class="mono"><?php echo htmlspecialchars($v['date_vente']); ?></td>
                        <td class="muted"><?php echo htmlspecialchars($v['client_nom'] ? $v['client_nom'] : 'Vente comptoir'); ?></td>
                        <td class="prix"><?php echo number_format($v['total'], 2, ',', ' '); ?> DH</td>
                        <td class="prix"><?php echo number_format($v['remise'], 2, ',', ' '); ?> DH</td>
                        <td class="actions">
                            <a class="bouton bouton--sm bouton--ligne" href="../../controllers/caissier/ticket.php?vente_id=<?php echo $v['id']; ?>" target="_blank">Voir ticket</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre consulté à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_caissier.php'); ?>
