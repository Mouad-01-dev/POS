<?php include('../../includes/header_stock.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Nouvel inventaire</h1><p class="text-sm text-gray-500">S?lectionnez un produit ou scannez son code-barres, puis saisissez le stock r?el.</p></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<div class="bg-white rounded shadow p-6 max-w-2xl mb-6">
  <label class="block text-sm font-medium mb-1">Scanner code-barres (inventaire)</label>
  <input type="text" id="scanInventaire" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Scanner ici puis Entr?e...">
  <p id="scanMsg" class="text-xs text-gray-500 mt-2"></p>
</div>

<div class="bg-white rounded shadow p-6 max-w-2xl">
<form method="post" action="">
  <div class="mb-4">
    <label class="block text-sm font-medium mb-1">Produit</label>
    <select name="produit_id" id="produitSelect" class="w-full border border-gray-300 rounded px-3 py-2" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($produits as $p) { ?>
        <option value="<?php echo $p['id']; ?>" data-stock="<?php echo intval($p['stock']); ?>" data-code="<?php echo htmlspecialchars($p['code_barres']); ?>" <?php if($produitIdValue==$p['id']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($p['nom'] . ' (' . $p['code_barres'] . ') - Stock: ' . $p['stock']); ?>
        </option>
      <?php } ?>
    </select>
  </div>
  <div class="mb-4">
    <label class="block text-sm font-medium mb-1">Stock th?orique (syst?me)</label>
    <input type="text" id="stockTheorique" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?php echo htmlspecialchars($stockTheoriqueAffiche); ?>" readonly>
  </div>
  <div class="mb-6">
    <label class="block text-sm font-medium mb-1">Stock r?el compt?</label>
    <input type="number" name="stock_reel" min="0" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($stockReelValue); ?>" required>
  </div>
  <div class="flex gap-3">
    <button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Enregistrer</button>
    <a href="../../controllers/stock/inventaire_read.php" class="px-4 py-2 rounded border">Retour</a>
  </div>
</form>
</div>

<script>
// Scan code-barres pour retrouver un produit dans l'inventaire
var scanInput = document.getElementById('scanInventaire');
var select = document.getElementById('produitSelect');
var stockTheo = document.getElementById('stockTheorique');
var scanMsg = document.getElementById('scanMsg');

if (select) {
    select.addEventListener('change', function() {
        var opt = select.options[select.selectedIndex];
        stockTheo.value = opt.getAttribute('data-stock') || '';
    });
    // d?clencher au chargement
    var opt = select.options[select.selectedIndex];
    if (opt) { stockTheo.value = opt.getAttribute('data-stock') || stockTheo.value; }
}

if (scanInput) {
    scanInput.focus();
    scanInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var code = scanInput.value.trim();
            var trouve = false;
            for (var i = 0; i < select.options.length; i++) {
                if (select.options[i].getAttribute('data-code') === code) {
                    select.selectedIndex = i;
                    stockTheo.value = select.options[i].getAttribute('data-stock') || '';
                    trouve = true;
                    break;
                }
            }
            scanMsg.textContent = trouve ? 'Produit trouv?.' : 'Produit introuvable.';
            scanMsg.style.color = trouve ? 'green' : 'red';
            scanInput.value = '';
        }
    });
}
</script>

<?php include('../../includes/footer_stock.php'); ?>
