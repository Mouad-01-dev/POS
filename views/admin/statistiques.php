<?php include('../../includes/header_admin.php'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#0F172A;">Statistiques</h1>
    <p class="text-sm text-gray-500">Indicateurs de vente et performance</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">Ventes du jour</p>
        <p class="text-2xl font-bold"><?php echo intval($ventesJour['total']); ?></p>
    </div>
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">CA du mois</p>
        <p class="text-2xl font-bold"><?php echo number_format($caMois, 2, ',', ' '); ?> DH</p>
    </div>
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">B?n?fice du mois</p>
        <p class="text-2xl font-bold"><?php echo number_format($beneficeMois, 2, ',', ' '); ?> DH</p>
    </div>
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">Panier moyen</p>
        <p class="text-2xl font-bold"><?php echo number_format($panierMoyen, 2, ',', ' '); ?> DH</p>
    </div>
</div>

<div class="bg-white rounded shadow p-4 mb-6">
    <h2 class="text-lg font-semibold mb-4" style="color:#0F172A;">Ventes des 7 derniers jours</h2>
    <div class="flex items-end gap-2 h-48 border-b border-gray-200 pb-2">
        <?php foreach ($jours as $jour) { 
            $val = $totaux[$jour];
            $hauteur = 5;
            if ($maxTotal > 0) { $hauteur = ($val / $maxTotal) * 100; if ($hauteur < 5 && $val > 0) { $hauteur = 5; } }
        ?>
            <div class="flex-1 flex flex-col items-center justify-end">
                <div class="text-xs text-gray-500 mb-1"><?php echo number_format($val, 0, ',', ' '); ?></div>
                <div class="w-full rounded-t" style="background-color:#2563EB; height: <?php echo $hauteur; ?>%; min-height:4px;"></div>
                <div class="text-xs mt-2 text-gray-500"><?php echo date('d/m', strtotime($jour)); ?></div>
            </div>
        <?php } ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded shadow p-4">
        <h2 class="text-lg font-semibold mb-4" style="color:#0F172A;">Top produits</h2>
        <table class="w-full text-sm table-simple">
            <thead><tr class="text-left text-gray-500"><th>Produit</th><th>Qt?</th><th>Total</th></tr></thead>
            <tbody>
                <?php foreach ($topProduits as $p) { ?>
                <tr>
                    <td class="py-2"><?php echo htmlspecialchars($p['nom']); ?></td>
                    <td><?php echo intval($p['quantite_vendue']); ?></td>
                    <td><?php echo number_format($p['total_vente'], 2, ',', ' '); ?> DH</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="bg-white rounded shadow p-4">
        <h2 class="text-lg font-semibold mb-4" style="color:#0F172A;">Ventes par caissier</h2>
        <table class="w-full text-sm table-simple">
            <thead><tr class="text-left text-gray-500"><th>Caissier</th><th>Nb ventes</th><th>Total</th></tr></thead>
            <tbody>
                <?php foreach ($ventesParCaissier as $c) { ?>
                <tr>
                    <td class="py-2"><?php echo htmlspecialchars($c['nom']); ?></td>
                    <td><?php echo intval($c['nb_ventes']); ?></td>
                    <td><?php echo number_format($c['total_ventes'], 2, ',', ' '); ?> DH</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../includes/footer_admin.php'); ?>
