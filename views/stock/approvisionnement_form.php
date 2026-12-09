<?php include('../../includes/header_stock.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Nouvel approvisionnement</h1></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>
<div class="bg-white rounded shadow p-6 max-w-2xl">
<form method="post" action="">
  <div class="mb-4"><label class="block text-sm font-medium mb-1">Produit</label>
    <select name="produit_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($produits as $p) { ?><option value="<?php echo $p['id']; ?>" <?php if($produitIdValue==$p['id']) echo 'selected'; ?>><?php echo htmlspecialchars($p['nom'].' ('.$p['code_barres'].')'); ?></option><?php } ?>
    </select>
  </div>
  <div class="mb-4"><label class="block text-sm font-medium mb-1">Fournisseur</label>
    <select name="fournisseur_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($fournisseurs as $f) { ?><option value="<?php echo $f['id']; ?>" <?php if($fournisseurIdValue==$f['id']) echo 'selected'; ?>><?php echo htmlspecialchars($f['nom']); ?></option><?php } ?>
    </select>
  </div>
  <div class="mb-4"><label class="block text-sm font-medium mb-1">Quantit?</label><input type="number" name="quantite" min="1" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($quantiteValue); ?>" required></div>
  <div class="mb-6"><label class="block text-sm font-medium mb-1">Prix d'achat unitaire (DH)</label><input type="number" step="0.01" name="prix_achat" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($prixAchatValue); ?>" required></div>
  <div class="flex gap-3"><button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Enregistrer</button><a href="../../controllers/stock/approvisionnement_read.php" class="px-4 py-2 rounded border">Retour</a></div>
</form></div>
<?php include('../../includes/footer_stock.php'); ?>
