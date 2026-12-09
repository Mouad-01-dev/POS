<?php include('../../includes/header_admin.php'); ?>

<div class="mb-6">
    <a href="../../controllers/admin/vente_read.php" class="text-sm" style="color:#2563EB;">&larr; Retour aux ventes</a>
    <h1 class="text-2xl font-bold mt-2" style="color:#0F172A;">D?tail de la vente #<?php echo $vente ? intval($vente['id']) : ''; ?></h1>
</div>

<?php if (!$vente) { ?>
    <div class="bg-white rounded shadow p-4">Vente introuvable.</div>
<?php } else { ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded shadow p-4">
            <h2 class="font-semibold mb-3" style="color:#0F172A;">Informations</h2>
            <p class="text-sm mb-1"><span class="text-gray-500">Date :</span> <?php echo htmlspecialchars($vente['date_vente']); ?></p>
            <p class="text-sm mb-1"><span class="text-gray-500">Caissier :</span> <?php echo htmlspecialchars($vente['caissier_nom']); ?></p>
            <p class="text-sm mb-1"><span class="text-gray-500">Client :</span> <?php echo $vente['client_nom'] ? htmlspecialchars($vente['client_nom']) : '-'; ?></p>
            <p class="text-sm mb-1"><span class="text-gray-500">Remise :</span> <?php echo number_format($vente['remise'], 2, ',', ' '); ?> DH</p>
            <p class="text-sm font-semibold"><span class="text-gray-500">Total :</span> <?php echo number_format($vente['total'], 2, ',', ' '); ?> DH</p>
        </div>
        <div class="bg-white rounded shadow p-4">
            <h2 class="font-semibold mb-3" style="color:#0F172A;">Paiement</h2>
            <?php if ($paiement) { ?>
                <p class="text-sm mb-1"><span class="text-gray-500">Mode :</span> <?php echo htmlspecialchars($paiement['mode']); ?></p>
                <p class="text-sm mb-1"><span class="text-gray-500">Montant re?u :</span> <?php echo number_format($paiement['montant_recu'], 2, ',', ' '); ?> DH</p>
                <p class="text-sm mb-1"><span class="text-gray-500">Monnaie rendue :</span> <?php echo number_format($paiement['monnaie_rendue'], 2, ',', ' '); ?> DH</p>
            <?php } else { ?>
                <p class="text-sm text-gray-500">Aucun paiement trouv?.</p>
            <?php } ?>
        </div>
    </div>

    <div class="bg-white rounded shadow p-4">
        <h2 class="font-semibold mb-3" style="color:#0F172A;">Lignes de vente</h2>
        <table class="w-full text-sm table-simple">
            <thead>
                <tr class="text-left text-gray-500">
                    <th>Produit</th>
                    <th>Code-barres</th>
                    <th>Prix unitaire</th>
                    <th>Quantit?</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $l) { 
                    $sousTotal = floatval($l['prix_unitaire']) * intval($l['quantite']);
                ?>
                <tr>
                    <td class="py-2"><?php echo htmlspecialchars($l['produit_nom']); ?></td>
                    <td><?php echo htmlspecialchars($l['code_barres']); ?></td>
                    <td><?php echo number_format($l['prix_unitaire'], 2, ',', ' '); ?> DH</td>
                    <td><?php echo intval($l['quantite']); ?></td>
                    <td><?php echo number_format($sousTotal, 2, ',', ' '); ?> DH</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<?php include('../../includes/footer_admin.php'); ?>
