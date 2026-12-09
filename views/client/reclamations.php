<?php include('../../includes/header_client.php'); ?>
<div class="flex justify-between items-center mb-6">
  <div><h1 class="text-2xl font-bold" style="color:#0F172A;">Mes r?clamations</h1></div>
  <a href="../../controllers/client/reclamation_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Nouvelle r?clamation</a>
</div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
  <table class="w-full text-sm table-simple">
    <thead><tr class="text-left text-gray-500"><th>Date</th><th>Sujet</th><th>Message</th><th>Statut</th></tr></thead>
    <tbody>
      <?php if (count($reclamations) == 0) { ?><tr><td colspan="4" class="py-3 text-gray-500">Aucune r?clamation.</td></tr><?php } ?>
      <?php foreach ($reclamations as $r) { ?>
      <tr>
        <td class="py-2"><?php echo htmlspecialchars($r['date_reclamation']); ?></td>
        <td><?php echo htmlspecialchars($r['sujet']); ?></td>
        <td><?php echo htmlspecialchars($r['message']); ?></td>
        <td><?php echo htmlspecialchars($r['statut']); ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('../../includes/footer_client.php'); ?>
