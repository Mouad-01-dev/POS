<?php include('../../includes/header_caissier.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Ouvrir la caisse</h1></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<?php if ($caisseOuverte) { ?>
  <div class="bg-white rounded shadow p-6 max-w-xl">
    <p class="text-green-700 font-semibold mb-2">Une caisse est d?j? ouverte.</p>
    <p class="text-sm text-gray-600">Ouverte le : <?php echo htmlspecialchars($caisseOuverte['date_ouverture']); ?></p>
    <p class="text-sm text-gray-600">Fond initial : <?php echo number_format($caisseOuverte['fond_initial'],2,',',' '); ?> DH</p>
    <a href="../../controllers/caissier/vente.php" class="inline-block mt-4 text-white px-4 py-2 rounded" style="background-color:#2563EB;">Aller ? la vente</a>
  </div>
<?php } else { ?>
  <div class="bg-white rounded shadow p-6 max-w-xl">
    <form method="post" action="">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Fond initial (DH)</label>
        <input type="number" step="0.01" min="0" name="fond_initial" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($fondValue); ?>" required>
      </div>
      <button type="submit" name="submit" value="Ouvrir" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Ouvrir la caisse</button>
    </form>
  </div>
<?php } ?>
<?php include('../../includes/footer_caissier.php'); ?>
