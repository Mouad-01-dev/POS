<?php include('../../includes/header_client.php'); ?>
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold" style="color:#0F172A;">Catalogue produits</h1>
    <p class="text-sm text-gray-500">Consultez nos produits et promotions.</p>
  </div>
  <form method="get" action="" class="flex flex-wrap gap-2">
    <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Rechercher..." class="border border-gray-300 rounded px-3 py-2 text-sm">
    <select name="categorie_id" class="border border-gray-300 rounded px-3 py-2 text-sm">
      <option value="0">Toutes cat?gories</option>
      <?php foreach ($categories as $cat) { ?>
        <option value="<?php echo $cat['id']; ?>" <?php if($categorieId==intval($cat['id'])) echo 'selected'; ?>><?php echo htmlspecialchars($cat['nom']); ?></option>
      <?php } ?>
    </select>
    <select name="tri" class="border border-gray-300 rounded px-3 py-2 text-sm">
      <option value="nom" <?php if($tri=='nom') echo 'selected'; ?>>Nom</option>
      <option value="prix_asc" <?php if($tri=='prix_asc') echo 'selected'; ?>>Prix croissant</option>
      <option value="prix_desc" <?php if($tri=='prix_desc') echo 'selected'; ?>>Prix d?croissant</option>
      <option value="nouveau" <?php if($tri=='nouveau') echo 'selected'; ?>>Nouveaut?s</option>
    </select>
    <button type="submit" class="text-white px-4 py-2 rounded text-sm" style="background-color:#2563EB;">Filtrer</button>
  </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach ($produits as $p) { ?>
    <div class="bg-white rounded shadow p-4 flex flex-col">
      <div class="h-40 bg-gray-100 rounded mb-3 flex items-center justify-center overflow-hidden">
        <?php if (!empty($p['image'])) { ?>
          <img src="../../<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['nom']); ?>" class="h-full w-full object-cover">
        <?php } else { ?>
          <span class="text-gray-400 text-sm">Aucune image</span>
        <?php } ?>
      </div>
      <div class="text-xs text-gray-500 mb-1"><?php echo htmlspecialchars($p['categorie_nom']); ?></div>
      <h3 class="font-semibold" style="color:#0F172A;"><?php echo htmlspecialchars($p['nom']); ?></h3>
      <div class="text-lg font-bold mt-1" style="color:#2563EB;"><?php echo number_format($p['prix_vente'],2,',',' '); ?> DH</div>
      <div class="mt-2 mb-3">
        <?php if (intval($p['stock']) > 0) { ?>
          <span class="badge badge-green">Disponible</span>
        <?php } else { ?>
          <span class="badge badge-red">Rupture</span>
        <?php } ?>
      </div>
      <a href="../../controllers/client/produit_detail.php?id=<?php echo $p['id']; ?>" class="mt-auto text-center text-white px-3 py-2 rounded text-sm" style="background-color:#0F172A;">Voir d?tails</a>
    </div>
  <?php } ?>
</div>
<?php if (count($produits) == 0) { ?><p class="text-gray-500 mt-4">Aucun produit trouv?.</p><?php } ?>
<?php include('../../includes/footer_client.php'); ?>
