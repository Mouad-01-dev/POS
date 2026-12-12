<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Ventes</p>
        <h2 class="page-titre">Ventes</h2>
        <p class="page-sous">Consultation de toutes les ventes encaissées.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($ventes); ?> tickets</span>
        <a href="../../controllers/admin/export_ventes.php" class="bouton bouton--sm">Exporter <span aria-hidden="true">→</span></a>
    </div>
</div>

<form method="get" action="../../controllers/admin/vente_read.php" class="catalogue-filtres" aria-label="Filtrer les ventes">
    <div class="champ-groupe">
        <label class="champ-label" for="date_debut">Date début</label>
        <input type="date" id="date_debut" name="date_debut" class="champ" value="<?php echo htmlspecialchars($dateDebut); ?>">
    </div>
    <div class="champ-groupe">
        <label class="champ-label" for="date_fin">Date fin</label>
        <input type="date" id="date_fin" name="date_fin" class="champ" value="<?php echo htmlspecialchars($dateFin); ?>">
    </div>
    <div class="champ-groupe">
        <label class="champ-label" for="caissier_id">Caissier</label>
        <select id="caissier_id" name="caissier_id" class="champ">
            <option value="0">Tous</option>
            <?php foreach ($caissiers as $c) { ?>
                <option value="<?php echo $c['id']; ?>" <?php if ($caissierId == $c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['nom']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="cluster">
        <button type="submit" class="bouton bouton--primaire">Filtrer</button>
        <a href="../../controllers/admin/vente_read.php" class="bouton bouton--ligne">Réinitialiser</a>
    </div>
</form>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Journal des ventes</h3>
            <p class="panel-sous"><?php echo htmlspecialchars($dateDebut); ?> → <?php echo htmlspecialchars($dateFin); ?></p>
        </div>
        <span class="etat etat--pointille"><?php echo count($ventes); ?> lignes</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Date</th>
                        <th>Caissier</th>
                        <th>Client</th>
                        <th style="text-align:right;">Total</th>
                        <th style="text-align:right;">Remise</th>
                        <th class="actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ventes) == 0) { ?>
                        <tr><td colspan="7"><div class="empty-state">Aucune vente trouvée sur cette période.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($ventes as $v) { ?>
                    <tr>
                        <td class="idx">#<?php echo str_pad(intval($v['id']), 4, '0', STR_PAD_LEFT); ?></td>
                        <td class="mono"><?php echo htmlspecialchars($v['date_vente']); ?></td>
                        <td><?php echo htmlspecialchars($v['caissier_nom']); ?></td>
                        <td class="muted"><?php echo $v['client_nom'] ? htmlspecialchars($v['client_nom']) : '—'; ?></td>
                        <td class="prix"><?php echo number_format($v['total'], 2, ',', ' '); ?> DH</td>
                        <td class="prix"><?php echo number_format($v['remise'], 2, ',', ' '); ?> DH</td>
                        <td class="actions">
                            <a href="../../controllers/admin/vente_detail.php?id=<?php echo $v['id']; ?>" class="bouton bouton--sm bouton--ligne">Détail</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Extrait généré à <span data-clock>--:--:--</span> · montants en dirhams</footer>
</section>

<?php include('../../includes/footer_admin.php'); ?>
