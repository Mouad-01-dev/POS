<?php include('../../includes/header_stock.php'); ?>
<link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39&display=swap" rel="stylesheet">
<div class="flex justify-between items-center mb-6">
  <div><h1 class="text-2xl font-bold" style="color:#0F172A;">?tiquettes produits</h1><p class="text-sm text-gray-500">Impression d'?tiquettes avec code-barres</p></div>
  <button onclick="window.print()" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">Imprimer</button>
</div>

<div class="bg-white rounded shadow p-4 mb-4">
  <p class="text-sm text-gray-500 mb-2">S?lectionnez les produits ? imprimer (ou imprimez tout).</p>
  <input type="text" id="searchTable" placeholder="Rechercher..." class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 text-sm">
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="zoneEtiquettes">
  <?php foreach ($produits as $p) { ?>
  <div class="etiquette bg-white border rounded p-4 text-center">
    <div class="font-semibold text-sm" style="color:#0F172A;"><?php echo htmlspecialchars($p['nom']); ?></div>
    <div class="text-lg font-bold" style="color:#2563EB;"><?php echo number_format($p['prix_vente'],2,',',' '); ?> DH</div>
    <div style="font-family: 'Libre Barcode 39', cursive; font-size:42px; line-height:1; margin:10px 0;">*<?php echo htmlspecialchars($p['code_barres']); ?>*</div>
    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($p['code_barres']); ?></div>
  </div>
  <?php } ?>
</div>

<style>
@media print {
  aside, header, footer, #searchTable, button, .no-print { display:none !important; }
  main { padding:0 !important; }
  body { background:white !important; }
  .etiquette { break-inside: avoid; border:1px solid #ccc; }
}
</style>
<?php include('../../includes/footer_stock.php'); ?>
