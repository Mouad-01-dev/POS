<?php include('../../includes/header_stock.php'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#0F172A;"><?php echo (!empty($id)) ? 'Modifier un produit' : 'Ajouter un produit'; ?></h1>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>
<?php if (!empty($successMesage)) { ?>
    <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<div class="bg-white rounded shadow p-6 max-w-3xl">
    <form method="post" action="" enctype="multipart/form-data">
        <?php if (!empty($id)) { ?><input type="hidden" name="id" value="<?php echo intval($id); ?>"><?php } ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nom</label>
                <input type="text" name="nom" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($nomValue); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Code-barres (12 chiffres)</label>
                <input type="text" name="code_barres" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($codeBarresValue); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Cat?gorie</label>
                <select name="categorie_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($categories as $cat) { ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if ($categorieIdValue == $cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['nom']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Prix d'achat (DH)</label>
                <input type="number" step="0.01" name="prix_achat" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($prixAchatValue); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Prix de vente (DH)</label>
                <input type="number" step="0.01" name="prix_vente" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($prixVenteValue); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Stock</label>
                <input type="number" name="stock" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($stockValue); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Seuil d'alerte</label>
                <input type="number" name="seuil_alerte" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($seuilAlerteValue); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Date de p?remption</label>
                <input type="date" name="date_peremption" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($datePeremptionValue); ?>">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Image</label>
            <?php if (!empty($imageValue)) { ?><p class="text-xs text-gray-500 mb-2">Image actuelle : <?php echo htmlspecialchars($imageValue); ?></p><?php } ?>
            <input type="file" name="image" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="flex gap-3">
            <button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Enregistrer</button>
            <a href="../../controllers/stock/produit_read.php" class="px-4 py-2 rounded border">Retour</a>
        </div>
    </form>
</div>

<?php include('../../includes/footer_stock.php'); ?>
