<?php include('../../includes/header_admin.php'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#0F172A;">Cat?gories</h1>
        <p class="text-sm text-gray-500">Gestion des cat?gories de produits</p>
    </div>
    <a href="../../controllers/admin/categorie_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Ajouter une cat?gorie</a>
</div>

<?php if (isset($_SESSION['flash_error'])) { ?>
    <div class="mb-4 p-3 rounded text-white text-sm" style="background-color:#dc2626;"><?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
<?php } ?>

<div class="bg-white rounded shadow p-4 overflow-x-auto">
    <table class="w-full text-sm table-simple">
        <thead>
            <tr class="text-left text-gray-500">
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat) { ?>
            <tr>
                <td class="py-2"><?php echo intval($cat['id']); ?></td>
                <td><?php echo htmlspecialchars($cat['nom']); ?></td>
                <td><?php echo htmlspecialchars($cat['description']); ?></td>
                <td class="space-x-2">
                    <a href="../../controllers/admin/categorie_update.php?idUpdated=<?php echo $cat['id']; ?>" class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;">Modifier</a>
                    <a href="../../controllers/admin/categorie_delete.php?idDeleted=<?php echo $cat['id']; ?>"
                       onclick="return confirm('Voulez-vous vraiment supprimer cette cat?gorie ?');"
                       class="text-white px-2 py-1 rounded text-xs" style="background-color:#dc2626;">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer_admin.php'); ?>
