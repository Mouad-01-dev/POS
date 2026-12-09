<?php include('../../includes/header_stock.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Importer des produits (CSV)</h1><p class="text-sm text-gray-500">Format: nom,code_barres,prix_achat,prix_vente,stock,seuil_alerte,date_peremption,categorie_id</p></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>
<div class="bg-white rounded shadow p-6 max-w-xl">
  <form method="post" action="" enctype="multipart/form-data">
    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Fichier CSV</label>
      <input type="file" name="csv" accept=".csv" class="w-full border border-gray-300 rounded px-3 py-2" required>
    </div>
    <div class="flex gap-3">
      <button type="submit" name="submit" value="Importer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Importer</button>
      <a href="../../controllers/stock/produit_read.php" class="px-4 py-2 rounded border">Retour</a>
    </div>
  </form>
</div>
<?php include('../../includes/footer_stock.php'); ?>
