<?php include('../../includes/header_admin.php'); ?>

<div class="ticker" aria-label="Indicateurs du jour">
    <span class="ticker-label">En direct</span>
    <div class="ticker-vue">
        <div class="ticker-piste">
            <div class="ticker-groupe">
                <span class="ticker-item">Ventes du jour <b><?php echo intval($ventesJour['total']); ?></b></span>
                <span class="ticker-item">Chiffre d'affaires <b><?php echo number_format($ventesJour['chiffre'], 2, ',', ' '); ?> DH</b></span>
                <span class="ticker-item">Panier moyen <b><?php echo number_format($panierMoyen, 2, ',', ' '); ?> DH</b></span>
                <span class="ticker-item">Catalogue <b><?php echo intval($totalProduits); ?> références</b></span>
                <span class="ticker-item">Clients <b><?php echo intval($totalClients); ?> inscrits</b></span>
                <span class="ticker-item">Bénéfice du mois <b><?php echo number_format($beneficeMois, 2, ',', ' '); ?> DH</b></span>
            </div>
        </div>
    </div>
</div>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Pilotage</p>
        <h2 class="page-titre">Journée du <span data-date><?php echo date('d/m/Y'); ?></span></h2>
        <p class="page-sous">Ventes, encaissements et activité du magasin.</p>
    </div>
    <div class="page-actions">
        <span class="statut-live"><span class="point-live"></span> Caisse active</span>
        <a class="bouton bouton--sm" href="../../controllers/admin/export_ventes.php">Exporter <span aria-hidden="true">→</span></a>
    </div>
</div>

<section class="kpi-grid" aria-label="Chiffres du jour">
    <article class="kpi">
        <span class="kpi-idx">01</span>
        <p class="kpi-label">Ventes du jour</p>
        <p class="kpi-num"><span data-count="<?php echo intval($ventesJour['total']); ?>">0</span></p>
        <p class="kpi-note">Transactions enregistrées aujourd'hui</p>
    </article>
    <article class="kpi">
        <span class="kpi-idx">02</span>
        <p class="kpi-label">CA du mois</p>
        <p class="kpi-num"><span data-count="<?php echo floatval($caMois); ?>" data-decimals="2" data-suffix=" DH">0 DH</span></p>
        <p class="kpi-note">Chiffre d'affaires mensuel</p>
    </article>
    <article class="kpi">
        <span class="kpi-idx">03</span>
        <p class="kpi-label">Panier moyen</p>
        <p class="kpi-num"><span data-count="<?php echo floatval($panierMoyen); ?>" data-decimals="2" data-suffix=" DH">0 DH</span></p>
        <p class="kpi-note"><?php echo intval($ventesJour['total']); ?> tickets encaissés</p>
    </article>
    <article class="kpi">
        <span class="kpi-idx">04</span>
        <p class="kpi-label">Bénéfice du mois</p>
        <p class="kpi-num"><span data-count="<?php echo floatval($beneficeMois); ?>" data-decimals="2" data-suffix=" DH">0 DH</span></p>
        <p class="kpi-note">Prix de vente − prix d'achat</p>
    </article>
</section>

<div class="admin-grid">
    <section class="panel">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Ventes — 7 derniers jours</h3>
                <p class="panel-sous">Montant encaissé par jour (DH)</p>
            </div>
            <span class="tampon tampon--sm">7 jours</span>
        </header>
        <div class="panel-corps">
            <?php if ($maxTotal <= 0) { ?>
                <div class="empty-state" style="padding:44px 16px;">
                    <?php echo sellio_icon('chart'); ?>
                    <div>Aucune vente enregistrée sur les 7 derniers jours.</div>
                </div>
            <?php } else { ?>
                <div class="chart" role="img" aria-label="Ventes journalières des 7 derniers jours">
                    <?php foreach ($jours as $jour) {
                        $val = $totaux[$jour];
                        $hauteur = ($val / $maxTotal) * 100;
                        if ($hauteur < 4 && $val > 0) { $hauteur = 4; }
                    ?>
                        <div class="chart-col" title="<?php echo date('d/m', strtotime($jour)); ?> : <?php echo number_format($val, 2, ',', ' '); ?> DH">
                            <span class="chart-value"><?php echo number_format($val, 0, ',', ' '); ?></span>
                            <div class="chart-track"><div class="chart-bar" style="--h: <?php echo round($hauteur, 1); ?>%"></div></div>
                            <span class="chart-label"><?php echo date('d/m', strtotime($jour)); ?></span>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>

    <section class="panel">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Top produits</h3>
                <p class="panel-sous">Meilleures ventes du mois</p>
            </div>
            <span class="etat etat--pointille">Top <?php echo count($topProduits); ?></span>
        </header>
        <div class="panel-corps">
            <?php if (count($topProduits) == 0) { ?>
                <div class="empty-state">Aucune vente enregistrée pour le moment.</div>
            <?php } else { ?>
                <ol class="classement">
                    <?php $rang = 0; foreach ($topProduits as $p) { $rang++; ?>
                        <li>
                            <span class="rang"><?php echo str_pad($rang, 2, '0', STR_PAD_LEFT); ?></span>
                            <span class="nom"><?php echo htmlspecialchars($p['nom']); ?><span class="meta"><?php echo intval($p['quantite_vendue']); ?> unités vendues</span></span>
                            <span class="val"><?php echo number_format($p['total_vente'], 2, ',', ' '); ?> DH</span>
                        </li>
                    <?php } ?>
                </ol>
            <?php } ?>
        </div>
        <footer class="panel-pied">Mise à jour à <span data-clock>--:--:--</span></footer>
    </section>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Ventes par caissier</h3>
            <p class="panel-sous">Performance de l'équipe de caisse</p>
        </div>
        <span class="tampon tampon--sm tampon--plein">À jour</span>
    </header>
    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Caissier</th>
                        <th>Nombre de ventes</th>
                        <th style="text-align:right;">Total encaissé</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ventesParCaissier) == 0) { ?>
                        <tr><td colspan="3"><div class="empty-state">Aucune donnée disponible.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($ventesParCaissier as $c) { ?>
                        <tr>
                            <td>
                                <div class="stat-inline">
                                    <span class="avatar avatar-sm" aria-hidden="true"><?php echo htmlspecialchars(strtoupper(substr($c['nom'], 0, 1))); ?></span>
                                    <strong><?php echo htmlspecialchars($c['nom']); ?></strong>
                                </div>
                            </td>
                            <td class="mono"><?php echo intval($c['nb_ventes']); ?></td>
                            <td class="prix"><?php echo number_format($c['total_ventes'], 2, ',', ' '); ?> DH</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <footer class="panel-pied">
        <span>Registre tenu à jour · <span data-clock>--:--:--</span> · <?php echo intval($ventesJour['total']); ?> tickets</span>
    </footer>
</section>

<?php include('../../includes/footer_admin.php'); ?>
