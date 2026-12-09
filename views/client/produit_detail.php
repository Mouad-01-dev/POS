<?php include('../../includes/header_client.php'); ?>
<a href="../../controllers/client/catalogue_read.php" class="text-sm underline" style="color:#2563EB;">&larr; Retour catalogue</a>

<?php if (!empty($errorMesage)) { ?><div class="mt-4 mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mt-4 mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<div class="bg-white rounded shadow p-6 mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="bg-gray-100 rounded min-h-64 flex items-center justify-center overflow-hidden">
    <?php if (!empty($produit['image'])) { ?>
      <img src="../../<?php echo htmlspecialchars($produit['image']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>" class="max-h-80 object-contain">
    <?php } else { ?>
      <span class="text-gray-400">Aucune image</span>
    <?php } ?>
  </div>
  <div>
    <div class="text-sm text-gray-500 mb-1"><?php echo htmlspecialchars($produit['categorie_nom']); ?></div>
    <h1 class="text-2xl font-bold" style="color:#0F172A;"><?php echo htmlspecialchars($produit['nom']); ?></h1>
    <div class="text-2xl font-bold mt-2" style="color:#2563EB;"><?php echo number_format($produit['prix_vente'],2,',',' '); ?> DH</div>
    <p class="text-sm text-gray-500 mt-2">Code-barres : <?php echo htmlspecialchars($produit['code_barres']); ?></p>
    <p class="mt-2"><?php if(intval($produit['stock'])>0){ ?><span class="badge badge-green">Disponible</span><?php } else { ?><span class="badge badge-red">Rupture</span><?php } ?></p>
    <p class="mt-3 text-sm">Note moyenne : <strong><?php echo number_format($moy,1); ?>/5</strong> (<?php echo count($avis); ?> avis)</p>

    <form method="post" action="" class="mt-4">
      <button type="submit" name="toggle_favori" value="1" class="px-4 py-2 rounded border">
        <?php echo $estFavori ? '? Retirer des favoris' : '? Ajouter aux favoris'; ?>
      </button>
    </form>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
  <div class="bg-white rounded shadow p-6">
    <h2 class="text-lg font-semibold mb-4" style="color:#0F172A;">Laisser un avis</h2>
    <form method="post" action="">
      <div class="mb-3">
        <label class="block text-sm mb-1">Note</label>
        <div class="star-rating flex gap-1 text-2xl" id="starRating">
          <?php for($i=1;$i<=5;$i++){ ?>
            <span class="star cursor-pointer text-gray-300" data-value="<?php echo $i; ?>">?</span>
          <?php } ?>
        </div>
        <input type="hidden" name="note" id="noteInput" value="5">
      </div>
      <div class="mb-4">
        <label class="block text-sm mb-1">Commentaire</label>
        <textarea name="commentaire" rows="3" class="w-full border border-gray-300 rounded px-3 py-2" required></textarea>
      </div>
      <button type="submit" name="submit_avis" value="1" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Publier l'avis</button>
    </form>
  </div>

  <div class="bg-white rounded shadow p-6">
    <h2 class="text-lg font-semibold mb-4" style="color:#0F172A;">Avis clients</h2>
    <?php if (count($avis) == 0) { ?><p class="text-sm text-gray-500">Aucun avis pour le moment.</p><?php } ?>
    <?php foreach ($avis as $a) { ?>
      <div class="border-b py-3">
        <div class="flex justify-between">
          <span class="font-medium text-sm"><?php echo htmlspecialchars($a['client_nom']); ?></span>
          <span class="text-sm text-yellow-500"><?php echo str_repeat('?', intval($a['note'])) . str_repeat('?', 5-intval($a['note'])); ?></span>
        </div>
        <p class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars($a['commentaire']); ?></p>
        <p class="text-xs text-gray-400 mt-1"><?php echo htmlspecialchars($a['date_avis']); ?></p>
      </div>
    <?php } ?>
  </div>
</div>

<script>
// ?toiles interactives
document.addEventListener('DOMContentLoaded', function(){
  var stars = document.querySelectorAll('#starRating .star');
  var input = document.getElementById('noteInput');
  function paint(v){ stars.forEach(function(s){ s.style.color = (parseInt(s.dataset.value,10) <= v) ? '#f59e0b' : '#d1d5db'; }); }
  paint(5);
  stars.forEach(function(s){ s.addEventListener('click', function(){ var v=parseInt(this.dataset.value,10); input.value=v; paint(v); }); });
});
</script>
<?php include('../../includes/footer_client.php'); ?>
