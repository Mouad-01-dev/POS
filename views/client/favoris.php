<?php include('../../includes/header_client.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Mes favoris</h1></div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
  <table class="w-full text-sm table-simple">
    <thead><tr class="text-left text-gray-500"><th>Produit</th><th>Cat?gorie</th><th>Prix</th><th>Stock</th><th>Action</th></tr></thead>
    <tbody>
      <?php if (count($favoris) == 0) { ?><tr><td colspan="5" class="py-3 text-gray-500">Aucun favori.</td></tr><?php } ?>
      <?php foreach ($favoris as $f) { ?>
      <tr>
        <td class="py-2"><?php echo htmlspecialchars($f['nom']); ?></td>
        <td><?php echo htmlspecialchars($f['categorie_nom']); ?></td>
        <td><?php echo number_format($f['prix_vente'],2,',',' '); ?> DH</td>
        <td><?php echo (intval($f['stock'])>0) ? '<span class="badge badge-green">Disponible</span>' : '<span class="badge badge-red">Rupture</span>'; ?></td>
        <td class="space-x-2">
          <a class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;" href="../../controllers/client/produit_detail.php?id=<?php echo $f['produit_id']; ?>">Voir</a>
          <a class="text-white px-2 py-1 rounded text-xs" style="background-color:#dc2626;" href="../../controllers/client/favori_delete.php?produit_id=<?php echo $f['produit_id']; ?>" onclick="return confirm('Retirer des favoris ?');">Retirer</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('../../includes/footer_client.php'); ?>
