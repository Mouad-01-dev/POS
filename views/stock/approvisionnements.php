<?php include('../../includes/header_stock.php'); ?>
<div class="flex justify-between items-center mb-6">
  <div><h1 class="text-2xl font-bold" style="color:#0F172A;">Approvisionnements</h1><p class="text-sm text-gray-500">Entr?es de stock par fournisseur</p></div>
  <a href="../../controllers/stock/approvisionnement_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Nouvel approvisionnement</a>
</div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
<table class="w-full text-sm table-simple">
<thead><tr class="text-left text-gray-500"><th>Date</th><th>Produit</th><th>Fournisseur</th><th>Gestionnaire</th><th>Quantit?</th><th>Prix achat</th></tr></thead>
<tbody>
<?php foreach ($approvisionnements as $a) { ?>
<tr>
  <td class="py-2"><?php echo htmlspecialchars($a['date_appro']); ?></td>
  <td><?php echo htmlspecialchars($a['produit_nom']); ?></td>
  <td><?php echo htmlspecialchars($a['fournisseur_nom']); ?></td>
  <td><?php echo htmlspecialchars($a['gestionnaire_nom']); ?></td>
  <td><?php echo intval($a['quantite']); ?></td>
  <td><?php echo number_format($a['prix_achat'],2,',',' '); ?> DH</td>
</tr>
<?php } ?>
</tbody></table></div>
<?php include('../../includes/footer_stock.php'); ?>
