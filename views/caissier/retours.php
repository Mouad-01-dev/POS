<?php include('../../includes/header_caissier.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Caisse / Retours</p>
        <h2 class="page-titre">Retours</h2>
        <p class="page-sous">Historique des retours produits.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($retours); ?> retours</span>
        <a href="../../controllers/caissier/retour_create.php" class="bouton bouton--sm bouton--primaire">+ Nouveau retour</a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Registre des retours</h3>
            <p class="panel-sous">Vente d'origine et motif déclaré</p>
        </div>
        <span class="etat etat--pointille">Après-vente</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Vente</th>
                        <th>Date vente</th>
                        <th>Motif</th>
                        <th>Date retour</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($retours) == 0) { ?>
                        <tr><td colspan="5"><div class="empty-state">Aucun retour enregistré.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($retours as $r) { ?>
                    <tr>
                        <td class="idx"><?php echo str_pad(intval($r['id']), 3, '0', STR_PAD_LEFT); ?></td>
                        <td>
                            <strong>#<?php echo intval($r['vente_id']); ?></strong>
                            <span class="tiny mono muted"><?php echo number_format($r['vente_total'], 2, ',', ' '); ?> DH</span>
                        </td>
                        <td class="mono"><?php echo htmlspecialchars($r['date_vente']); ?></td>
                        <td><?php echo htmlspecialchars($r['motif']); ?></td>
                        <td class="mono"><?php echo htmlspecialchars($r['date_retour']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre consulté à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_caissier.php'); ?>
