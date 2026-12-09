<?php include('../../includes/header_stock.php'); ?>
<div class="flex justify-between items-center mb-6">
  <div><h1 class="text-2xl font-bold" style="color:#0F172A;">Fournisseurs</h1><p class="text-sm text-gray-500">Gestion des fournisseurs</p></div>
  <a href="../../controllers/stock/fournisseur_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Ajouter</a>
</div>
<div class="bg-white rounded shadow p-4 overflow-x-auto">
<table class="w-full text-sm table-simple">
<thead><tr class="text-left text-gray-500"><th>ID</th><th>Nom</th><th>T?l?phone</th><th>Adresse</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($fournisseurs as $f) { ?>
<tr>
  <td class="py-2"><?php echo intval($f['id']); ?></td>
  <td><?php echo htmlspecialchars($f['nom']); ?></td>
  <td><?php echo htmlspecialchars($f['telephone']); ?></td>
  <td><?php echo htmlspecialchars($f['adresse']); ?></td>
  <td class="space-x-2">
    <a href="../../controllers/stock/fournisseur_update.php?idUpdated=<?php echo $f['id']; ?>" class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;">Modifier</a>
    <a href="../../controllers/stock/fournisseur_delete.php?idDeleted=<?php echo $f['id']; ?>" onclick="return confirm('Supprimer ce fournisseur ?');" class="text-white px-2 py-1 rounded text-xs" style="background-color:#dc2626;">Supprimer</a>
  </td>
</tr>
<?php } ?>
</tbody></table></div>
<?php include('../../includes/footer_stock.php'); ?>
