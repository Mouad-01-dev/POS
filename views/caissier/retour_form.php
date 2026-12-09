<?php include('../../includes/header_caissier.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Nouveau retour</h1></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>
<div class="bg-white rounded shadow p-6 max-w-xl">
  <form method="post" action="">
    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">ID de la vente</label>
      <input type="number" name="vente_id" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($venteIdValue); ?>" required>
    </div>
    <div class="mb-6">
      <label class="block text-sm font-medium mb-1">Motif du retour</label>
      <input type="text" name="motif" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($motifValue); ?>" required>
    </div>
    <div class="flex gap-3">
      <button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Enregistrer</button>
      <a href="../../controllers/caissier/retour_read.php" class="px-4 py-2 rounded border">Retour</a>
    </div>
  </form>
</div>
<?php include('../../includes/footer_caissier.php'); ?>
