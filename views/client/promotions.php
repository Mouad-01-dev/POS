<?php include('../../includes/header_client.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Promotions actives</h1></div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <?php if (count($promotions) == 0) { ?><p class="text-gray-500">Aucune promotion active.</p><?php } ?>
  <?php foreach ($promotions as $p) { ?>
    <div class="bg-white rounded shadow p-5 border-l-4" style="border-color:#2563EB;">
      <h3 class="font-semibold text-lg" style="color:#0F172A;"><?php echo htmlspecialchars($p['nom']); ?></h3>
      <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($p['description']); ?></p>
      <p class="mt-3"><span class="badge badge-green">-<?php echo number_format($p['taux_remise'],2,',',' '); ?> %</span></p>
      <p class="text-xs text-gray-500 mt-2">Du <?php echo htmlspecialchars($p['date_debut']); ?> au <?php echo htmlspecialchars($p['date_fin']); ?></p>
    </div>
  <?php } ?>
</div>
<?php include('../../includes/footer_client.php'); ?>
