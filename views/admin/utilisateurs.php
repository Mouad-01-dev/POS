<?php include('../../includes/header_admin.php'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#0F172A;">Utilisateurs</h1>
        <p class="text-sm text-gray-500">Gestion des comptes (admin, stock, caissier, client)</p>
    </div>
    <a href="../../controllers/admin/utilisateur_create.php" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">+ Ajouter un utilisateur</a>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] == 'self') { ?>
    <div class="mb-4 p-3 rounded text-white text-sm" style="background-color:#dc2626;">Vous ne pouvez pas supprimer votre propre compte.</div>
<?php } ?>

<!-- Recherche simple (filtre JS) -->
<div class="bg-white rounded shadow p-4 mb-4">
    <input type="text" id="searchTable" placeholder="Rechercher un utilisateur..." class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 text-sm">
</div>

<div class="bg-white rounded shadow p-4 overflow-x-auto">
    <table class="w-full text-sm table-simple" id="dataTable">
        <thead>
            <tr class="text-left text-gray-500">
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>R?le</th>
                <th>Actif</th>
                <th>Tentatives</th>
                <th>Derni?re connexion</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $u) { ?>
            <tr>
                <td class="py-2"><?php echo intval($u['id']); ?></td>
                <td><?php echo htmlspecialchars($u['nom']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo htmlspecialchars($u['role']); ?></td>
                <td>
                    <?php if (intval($u['actif']) == 1) { ?>
                        <span class="badge badge-green">Actif</span>
                    <?php } else { ?>
                        <span class="badge badge-red">Inactif</span>
                    <?php } ?>
                </td>
                <td><?php echo intval($u['tentatives']); ?></td>
                <td><?php echo htmlspecialchars($u['derniere_connexion']); ?></td>
                <td class="space-x-2">
                    <a href="../../controllers/admin/utilisateur_update.php?idUpdated=<?php echo $u['id']; ?>" class="text-white px-2 py-1 rounded text-xs" style="background-color:#2563EB;">Modifier</a>
                    <a href="../../controllers/admin/utilisateur_toggle.php?id=<?php echo $u['id']; ?>" class="text-white px-2 py-1 rounded text-xs" style="background-color:#0F172A;">
                        <?php echo (intval($u['actif']) == 1) ? 'D?sactiver' : 'Activer'; ?>
                    </a>
                    <a href="../../controllers/admin/utilisateur_delete.php?idDeleted=<?php echo $u['id']; ?>"
                       onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');"
                       class="text-white px-2 py-1 rounded text-xs" style="background-color:#dc2626;">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer_admin.php'); ?>
