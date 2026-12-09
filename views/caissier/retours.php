<?php include('../../includes/header_caissier.php'); ?>
<div class="flex justify-between items-center mb-6">
  <div><h1 class="text-2xl font-bold" style="color:#0F172A;">Retours</h1><p class="text-sm text-gray-500">Historique des retours produits</p></div>
  <a href="../../controllers/caissier/retour_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Nouveau retour</a>
</div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
<table class="w-full text-sm table-simple">
  <thead><tr class="text-left text-gray-500"><th>ID</th><th>Vente</th><th>Date vente</th><th>Motif</th><th>Date retour</th></tr></thead>
  <tbody>
    <?php foreach ($retours as $r) { ?>
    <tr>
      <td class="py-2"><?php echo intval($r['id']); ?></td>
      <td>#<?php echo intval($r['vente_id']); ?> (<?php echo number_format($r['vente_total'],2,',',' '); ?> DH)</td>
      <td><?php echo htmlspecialchars($r['date_vente']); ?></td>
      <td><?php echo htmlspecialchars($r['motif']); ?></td>
      <td><?php echo htmlspecialchars($r['date_retour']); ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
</div>
<?php include('../../includes/footer_caissier.php'); ?>
