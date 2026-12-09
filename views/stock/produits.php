<?php include('../../includes/header_stock.php'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#0F172A;">Produits</h1>
        <p class="text-sm text-gray-500">Gestion des produits et du stock</p>
    </div>
    <div class="space-x-2">
        <a href="../../controllers/stock/produit_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Ajouter</a>
        <a href="../../controllers/stock/produit_import.php" class="px-4 py-2 rounded text-sm border">Importer CSV</a>
    </div>
</div>

<div class="bg-white rounded shadow p-4 mb-4">
    <input type="text" id="searchTable" placeholder="Rechercher un produit (nom, code-barres)..." class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 text-sm">
</div>

<div class="bg-white rounded shadow p-4 overflow-x-auto">
    <table class="w-full text-sm table-simple" id="dataTable">
        <thead>
            <tr class="text-left text-gray-500">
                <th>ID</th>
                <th>Nom</th>
                <th>Code-barres</th>
                <th>Cat?gorie</th>
                <th>Prix achat</th>
                <th>Prix vente</th>
                <th>Stock</th>
                <th>Seuil</th>
                <th>P?remption</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p) { 
                $rupture = (intval($p['stock']) <= intval($p['seuil_alerte']));
            ?>
            <tr>
                <td class="py-2"><?php echo intval($p['id']); ?></td>
                <td><?php echo htmlspecialchars($p['nom']); ?></td>
                <td><?php echo htmlspecialchars($p['code_barres']); ?></td>
                <td><?php echo htmlspecialchars($p['categorie_nom']); ?></td>
                <td><?php echo number_format($p['prix_achat'], 2, ',', ' '); ?></td>
                <td><?php echo number_format($p['prix_vente'], 2, ',', ' '); ?></td>
                <td>
                    <?php echo intval($p['stock']); ?>
                    <?php if ($rupture) { ?><span class="badge badge-red ml-1">Alerte</span><?php } ?>
                </td>
                <td><?php echo intval($p['seuil_alerte']); ?></td>
                <td><?php echo htmlspecialchars($p['date_peremption']); ?></td>
                <td class="space-x-2 whitespace-nowrap">
                    <a href="../../controllers/stock/produit_update.php?idUpdated=<?php echo $p['id']; ?>" class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;">Modifier</a>
                    <a href="../../controllers/stock/produit_delete.php?idDeleted=<?php echo $p['id']; ?>" onclick="return confirm('Supprimer ce produit ?');" class="text-white px-2 py-1 rounded text-xs" style="background-color:#dc2626;">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer_stock.php'); ?>
