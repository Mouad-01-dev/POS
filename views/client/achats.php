<?php include('../../includes/header_client.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Mes achats</h1><p class="text-sm text-gray-500">Historique de vos achats.</p></div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
  <table class="w-full text-sm table-simple">
    <thead><tr class="text-left text-gray-500"><th>#</th><th>Date</th><th>Total</th><th>Remise</th><th>Mode</th><th>Ticket</th></tr></thead>
    <tbody>
      <?php if (count($ventes) == 0) { ?><tr><td colspan="6" class="py-3 text-gray-500">Aucun achat.</td></tr><?php } ?>
      <?php foreach ($ventes as $v) { ?>
      <tr>
        <td class="py-2"><?php echo intval($v['id']); ?></td>
        <td><?php echo htmlspecialchars($v['date_vente']); ?></td>
        <td class="font-semibold"><?php echo number_format($v['total'],2,',',' '); ?> DH</td>
        <td><?php echo number_format($v['remise'],2,',',' '); ?> DH</td>
        <td><?php echo htmlspecialchars($v['mode']); ?></td>
        <td><a class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;" href="../../controllers/client/ticket.php?vente_id=<?php echo $v['id']; ?>" target="_blank">Voir ticket</a></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('../../includes/footer_client.php'); ?>
