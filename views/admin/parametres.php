<?php include('../../includes/header_admin.php'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#0F172A;">Param?tres du magasin</h1>
    <p class="text-sm text-gray-500">Informations g?n?rales utilis?es sur les tickets et l'interface</p>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>
<?php if (!empty($successMesage)) { ?>
    <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form method="post" action="" enctype="multipart/form-data">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nom du magasin</label>
            <input type="text" name="nom_magasin" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($nomValue); ?>" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Adresse</label>
            <input type="text" name="adresse" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($adresseValue); ?>">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">T?l?phone</label>
            <input type="text" name="telephone" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($telephoneValue); ?>">
        </div>
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Taux TVA (%)</label>
                <input type="number" step="0.01" name="taux_tva" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($tvaValue); ?>">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Devise</label>
                <input type="text" name="devise" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($deviseValue); ?>">
            </div>
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Logo</label>
            <?php if (!empty($logoValue)) { ?>
                <p class="text-xs text-gray-500 mb-2">Logo actuel : <?php echo htmlspecialchars($logoValue); ?></p>
            <?php } ?>
            <input type="file" name="logo" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Enregistrer</button>
    </form>
</div>

<?php include('../../includes/footer_admin.php'); ?>
