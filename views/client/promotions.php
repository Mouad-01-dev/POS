<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Promotions</p>
        <h1 class="page-titre">Promotions actives</h1>
        <p class="page-sous">Réductions en cours, valables jusqu'à la date indiquée.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($promotions); ?> offre<?php echo count($promotions) > 1 ? 's' : ''; ?></span>
    </div>
</div>

<?php if (count($promotions) == 0) { ?>
    <div class="panel">
        <div class="empty-state">
            <?php echo sellio_icon('tag'); ?>
            <div>Aucune promotion active pour le moment.</div>
        </div>
    </div>
<?php } else { ?>
    <div class="etiquettes">
        <?php foreach ($promotions as $p) { ?>
            <article class="etiquette">
                <div class="etiquette__haut">
                    <span class="etiquette__nom"><?php echo htmlspecialchars($p['nom']); ?></span>
                    <span class="tampon tampon--sm tampon--plein">-<?php echo number_format($p['taux_remise'], 0, ',', ' '); ?> %</span>
                </div>
                <?php if (!empty($p['description'])) { ?>
                    <p class="small muted"><?php echo htmlspecialchars($p['description']); ?></p>
                <?php } ?>
                <span class="etiquette__prix"><?php echo number_format($p['taux_remise'], 2, ',', ' '); ?> <small>% DE REMISE</small></span>
                <span class="etiquette__meta">
                    <span>Du <?php echo date('d/m', strtotime($p['date_debut'])); ?></span>
                    <span>Au <?php echo date('d/m/Y', strtotime($p['date_fin'])); ?></span>
                </span>
            </article>
        <?php } ?>
    </div>
<?php } ?>

<p class="tiny mono muted" style="text-align:center; letter-spacing:.08em; margin-top:18px;">SELLIO · OFFRES DU MOMENT · NON CUMULABLES · PRIX EN DIRHAMS</p>

<?php include('../../includes/footer_client.php'); ?>
