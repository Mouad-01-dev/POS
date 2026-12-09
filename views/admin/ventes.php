<?php include('../../includes/header_admin.php'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#0F172A;">Ventes</h1>
        <p class="text-sm text-gray-500">Consultation de toutes les ventes</p>
    </div>
</div>

<!-- Filtres -->
<div class="bg-white rounded shadow p-4 mb-4">
    <form method="get" action="../../controllers/admin/vente_read.php" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Date d?but</label>
            <input type="date" name="date_debut" value="<?php echo htmlspecialchars($dateDebut); ?>" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Date fin</label>
            <input type="date" name="date_fin" value="<?php echo htmlspecialchars($dateFin); ?>" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Caissier</label>
            <select name="caissier_id" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                <option value="0">Tous</option>
                <?php foreach ($caissiers as $c) { ?>
                    <option value="<?php echo $c['id']; ?>" <?php if ($caissierId == $c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['nom']); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">Filtrer</button>
            <a href="../../controllers/admin/vente_read.php" class="px-4 py-2 rounded border text-sm">R?initialiser</a>
        </div>
    </form>
</div>

<div class="bg-white rounded shadow p-4 overflow-x-auto">
    <table class="w-full text-sm table-simple">
        <thead>
            <tr class="text-left text-gray-500">
                <th>ID</th>
                <th>Date</th>
                <th>Caissier</th>
                <th>Client</th>
                <th>Total</th>
                <th>Remise</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($ventes) == 0) { ?>
                <tr><td colspan="7" class="py-3 text-gray-500">Aucune vente trouv?e.</td></tr>
            <?php } ?>
            <?php foreach ($ventes as $v) { ?>
            <tr>
                <td class="py-2">#<?php echo intval($v['id']); ?></td>
                <td><?php echo htmlspecialchars($v['date_vente']); ?></td>
                <td><?php echo htmlspecialchars($v['caissier_nom']); ?></td>
                <td><?php echo $v['client_nom'] ? htmlspecialchars($v['client_nom']) : '-'; ?></td>
                <td><?php echo number_format($v['total'], 2, ',', ' '); ?> DH</td>
                <td><?php echo number_format($v['remise'], 2, ',', ' '); ?> DH</td>
                <td>
                    <a href="../../controllers/admin/vente_detail.php?id=<?php echo $v['id']; ?>" class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;">D?tail</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer_admin.php'); ?>
