<?php include('../../includes/header_stock.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Alertes</h1><p class="text-sm text-gray-500">Produits en rupture / stock faible et produits bient?t p?rim?s</p></div>

<div class="bg-white rounded shadow p-4 mb-6">
  <h2 class="text-lg font-semibold mb-3" style="color:#0F172A;">Rupture / stock faible</h2>
  <table class="w-full text-sm table-simple">
    <thead><tr class="text-left text-gray-500"><th>Produit</th><th>Code-barres</th><th>Stock</th><th>Seuil</th><th>Cat?gorie</th></tr></thead>
    <tbody>
      <?php if (count($ruptures) == 0) { ?><tr><td colspan="5" class="py-3 text-gray-500">Aucune alerte.</td></tr><?php } ?>
      <?php foreach ($ruptures as $p) { ?>
      <tr>
        <td class="py-2"><?php echo htmlspecialchars($p['nom']); ?></td>
        <td><?php echo htmlspecialchars($p['code_barres']); ?></td>
        <td><span class="badge badge-red"><?php echo intval($p['stock']); ?></span></td>
        <td><?php echo intval($p['seuil_alerte']); ?></td>
        <td><?php echo htmlspecialchars($p['categorie_nom']); ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<div class="bg-white rounded shadow p-4">
  <h2 class="text-lg font-semibold mb-3" style="color:#0F172A;">P?remption proche (7 jours)</h2>
  <table class="w-full text-sm table-simple">
    <thead><tr class="text-left text-gray-500"><th>Produit</th><th>Code-barres</th><th>Date p?remption</th><th>Stock</th></tr></thead>
    <tbody>
      <?php if (count($peremptions) == 0) { ?><tr><td colspan="4" class="py-3 text-gray-500">Aucun produit bient?t p?rim?.</td></tr><?php } ?>
      <?php foreach ($peremptions as $p) { ?>
      <tr>
        <td class="py-2"><?php echo htmlspecialchars($p['nom']); ?></td>
        <td><?php echo htmlspecialchars($p['code_barres']); ?></td>
        <td class="text-red-600 font-semibold"><?php echo htmlspecialchars($p['date_peremption']); ?></td>
        <td><?php echo intval($p['stock']); ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('../../includes/footer_stock.php'); ?>
