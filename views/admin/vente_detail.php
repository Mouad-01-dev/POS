<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Vente</p>
        <h2 class="page-titre">Détail de la vente #<?php echo $vente ? intval($vente['id']) : ''; ?></h2>
        <p class="page-sous">Informations, paiement et lignes du ticket.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/admin/vente_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour aux ventes</a>
    </div>
</div>

<?php if (!$vente) { ?>
    <section class="panel">
        <div class="panel-corps">
            <div class="empty-state">Vente introuvable.</div>
        </div>
    </section>
<?php } else { ?>
    <div class="duo-grid">
        <section class="panel">
            <header class="panel-entete">
                <div>
                    <h3 class="panel-titre">Informations</h3>
                    <p class="panel-sous">Ticket #<?php echo str_pad(intval($vente['id']), 4, '0', STR_PAD_LEFT); ?></p>
                </div>
                <span class="tampon tampon--sm tampon--plein">Payé</span>
            </header>
            <div class="panel-corps">
                <div class="pay-lignes" style="margin-top:0;">
                    <div class="pay-line"><span>Date</span><strong><?php echo htmlspecialchars($vente['date_vente']); ?></strong></div>
                    <div class="pay-line"><span>Caissier</span><strong><?php echo htmlspecialchars($vente['caissier_nom']); ?></strong></div>
                    <div class="pay-line"><span>Client</span><strong><?php echo $vente['client_nom'] ? htmlspecialchars($vente['client_nom']) : 'Vente comptoir'; ?></strong></div>
                    <div class="pay-line"><span>Remise</span><strong><?php echo number_format($vente['remise'], 2, ',', ' '); ?> DH</strong></div>
                </div>
                <div class="ticket-total">
                    <span class="ticket-total__label">Total</span>
                    <span class="ticket-total__valeur" style="font-size:1.9rem;"><?php echo number_format($vente['total'], 2, ',', ' '); ?> <small>DH</small></span>
                </div>
            </div>
        </section>

        <section class="panel">
            <header class="panel-entete">
                <div>
                    <h3 class="panel-titre">Paiement</h3>
                    <p class="panel-sous">Encaissement enregistré</p>
                </div>
                <?php if ($paiement) { ?>
                    <span class="etat etat--pointille"><?php echo htmlspecialchars($paiement['mode']); ?></span>
                <?php } ?>
            </header>
            <div class="panel-corps">
                <?php if ($paiement) { ?>
                    <div class="pay-lignes" style="margin-top:0;">
                        <div class="pay-line"><span>Mode</span><strong><?php echo htmlspecialchars($paiement['mode']); ?></strong></div>
                        <div class="pay-line"><span>Montant reçu</span><strong><?php echo number_format($paiement['montant_recu'], 2, ',', ' '); ?> DH</strong></div>
                        <div class="pay-line"><span>Monnaie rendue</span><strong><?php echo number_format($paiement['monnaie_rendue'], 2, ',', ' '); ?> DH</strong></div>
                    </div>
                <?php } else { ?>
                    <div class="empty-state">Aucun paiement trouvé.</div>
                <?php } ?>
            </div>
        </section>
    </div>

    <section class="panel">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Lignes de vente</h3>
                <p class="panel-sous"><?php echo count($lignes); ?> ligne<?php echo count($lignes) > 1 ? 's' : ''; ?> sur le ticket</p>
            </div>
            <span class="etat etat--pointille">Détail</span>
        </header>

        <div class="panel-corps panel-corps--sec">
            <div class="registre-wrap">
                <table class="registre">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Code-barres</th>
                            <th style="text-align:right;">Prix unitaire</th>
                            <th style="text-align:right;">Quantité</th>
                            <th style="text-align:right;">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $l) {
                            $sousTotal = floatval($l['prix_unitaire']) * intval($l['quantite']);
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($l['produit_nom']); ?></strong></td>
                            <td class="mono"><?php echo htmlspecialchars($l['code_barres']); ?></td>
                            <td class="prix"><?php echo number_format($l['prix_unitaire'], 2, ',', ' '); ?> DH</td>
                            <td class="prix"><?php echo intval($l['quantite']); ?></td>
                            <td class="prix"><?php echo number_format($sousTotal, 2, ',', ' '); ?> DH</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php } ?>

<?php include('../../includes/footer_admin.php'); ?>
