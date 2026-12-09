<?php include('../../includes/header_admin.php'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#0F172A;">
        <?php echo (!empty($id)) ? 'Modifier un utilisateur' : 'Ajouter un utilisateur'; ?>
    </h1>
    <p class="text-sm text-gray-500">Remplissez le formulaire ci-dessous.</p>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;">
        <?php echo htmlspecialchars($errorMesage); ?>
    </div>
<?php } ?>

<?php if (!empty($successMesage)) { ?>
    <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;">
        <?php echo htmlspecialchars($successMesage); ?>
    </div>
<?php } ?>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form method="post" action="">
        <?php if (!empty($id)) { ?>
            <input type="hidden" name="id" value="<?php echo intval($id); ?>">
        <?php } ?>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nom</label>
            <input type="text" name="nom" class="w-full border border-gray-300 rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($nomValue); ?>" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($emailValue); ?>" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">
                Mot de passe <?php echo (!empty($id)) ? '(laisser vide pour ne pas changer)' : ''; ?>
            </label>
            <input type="password" name="password" class="w-full border border-gray-300 rounded px-3 py-2" <?php echo (empty($id)) ? 'required' : ''; ?>>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">R?le</label>
            <select name="role" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="admin" <?php if ($roleValue == 'admin') echo 'selected'; ?>>Administrateur</option>
                <option value="stock" <?php if ($roleValue == 'stock') echo 'selected'; ?>>Gestionnaire de stock</option>
                <option value="caissier" <?php if ($roleValue == 'caissier') echo 'selected'; ?>>Caissier</option>
                <option value="client" <?php if ($roleValue == 'client') echo 'selected'; ?>>Client</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center">
                <input type="checkbox" name="actif" value="1" <?php if (intval($actifValue) == 1) echo 'checked'; ?>>
                <span class="ml-2 text-sm">Compte actif</span>
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">
                Enregistrer
            </button>
            <a href="../../controllers/admin/utilisateur_read.php" class="px-4 py-2 rounded border">Retour</a>
        </div>
    </form>
</div>

<?php include('../../includes/footer_admin.php'); ?>
