<?php include('../../includes/header_stock.php'); ?>
<div class="flex justify-between items-center mb-6">
  <div><h1 class="text-2xl font-bold" style="color:#0F172A;">Inventaire</h1><p class="text-sm text-gray-500">Comparaison stock th?orique / stock r?el</p></div>
  <a href="../../controllers/stock/inventaire_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Nouvel inventaire</a>
</div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
<table class="w-full text-sm table-simple">
<thead><tr class="text-left text-gray-500"><th>Date</th><th>Produit</th><th>Code-barres</th><th>Stock th?orique</th><th>Stock r?el</th><th>?cart</th><th>Gestionnaire</th></tr></thead>
<tbody>
<?php foreach ($inventaires as $i) { $ecart = intval($i['ecart']); ?>
<tr>
  <td class="py-2"><?php echo htmlspecialchars($i['date_inventaire']); ?></td>
  <td><?php echo htmlspecialchars($i['produit_nom']); ?></td>
  <td><?php echo htmlspecialchars($i['code_barres']); ?></td>
  <td><?php echo intval($i['stock_theorique']); ?></td>
  <td><?php echo intval($i['stock_reel']); ?></td>
  <td class="<?php echo ($ecart == 0) ? 'text-green-600' : 'text-red-600'; ?> font-semibold"><?php echo ($ecart > 0 ? '+' : '') . $ecart; ?></td>
  <td><?php echo htmlspecialchars($i['gestionnaire_nom']); ?></td>
</tr>
<?php } ?>
</tbody></table></div>
<?php include('../../includes/footer_stock.php'); ?>
