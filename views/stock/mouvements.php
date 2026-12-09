<?php include('../../includes/header_stock.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Mouvements de stock</h1><p class="text-sm text-gray-500">Historique des entr?es, sorties et ajustements</p></div>
<div class="bg-white rounded shadow p-4 mb-4"><input type="text" id="searchTable" placeholder="Rechercher..." class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 text-sm"></div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
<table class="w-full text-sm table-simple" id="dataTable">
<thead><tr class="text-left text-gray-500"><th>Date</th><th>Produit</th><th>Code-barres</th><th>Type</th><th>Quantit?</th><th>Motif</th></tr></thead>
<tbody>
<?php foreach ($mouvements as $m) { ?>
<tr>
  <td class="py-2"><?php echo htmlspecialchars($m['date_mouvement']); ?></td>
  <td><?php echo htmlspecialchars($m['produit_nom']); ?></td>
  <td><?php echo htmlspecialchars($m['code_barres']); ?></td>
  <td><?php echo htmlspecialchars($m['type']); ?></td>
  <td><?php echo intval($m['quantite']); ?></td>
  <td><?php echo htmlspecialchars($m['motif']); ?></td>
</tr>
<?php } ?>
</tbody></table></div>
<?php include('../../includes/footer_stock.php'); ?>
