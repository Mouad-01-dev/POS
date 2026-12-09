<?php include('../../includes/header_client.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Ma carte fid?lit?</h1></div>
<?php if ($carte) { ?>
  <div class="bg-white rounded shadow p-6 max-w-lg">
    <div class="text-sm text-gray-500">Code carte</div>
    <div class="text-2xl font-bold mb-4" style="color:#2563EB;"><?php echo htmlspecialchars($carte['code_carte']); ?></div>
    <div class="grid grid-cols-2 gap-4">
      <div class="p-4 rounded" style="background-color:#F1F5F9;">
        <div class="text-sm text-gray-500">Points</div>
        <div class="text-3xl font-bold" style="color:#0F172A;"><?php echo intval($carte['points']); ?></div>
      </div>
      <div class="p-4 rounded" style="background-color:#F1F5F9;">
        <div class="text-sm text-gray-500">Niveau</div>
        <div class="text-2xl font-bold" style="color:#0F172A;"><?php echo htmlspecialchars($carte['niveau']); ?></div>
      </div>
    </div>
    <p class="text-sm text-gray-500 mt-4">1 point pour chaque 10 DH d'achat. Niveaux : Bronze (&lt;200), Argent (200+), Or (500+).</p>
  </div>
<?php } else { ?>
  <p class="text-gray-500">Aucune carte fid?lit? trouv?e.</p>
<?php } ?>
<?php include('../../includes/footer_client.php'); ?>
