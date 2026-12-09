<?php include('../../includes/header_caissier.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Fermer la caisse</h1></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>

<?php if ($caisseOuverte) { 
  $theorique = floatval($caisseOuverte['fond_initial']) + $totalVentes;
?>
  <div class="bg-white rounded shadow p-6 max-w-xl">
    <p class="text-sm text-gray-600 mb-1">Caisse ouverte le : <?php echo htmlspecialchars($caisseOuverte['date_ouverture']); ?></p>
    <p class="text-sm text-gray-600 mb-1">Fond initial : <?php echo number_format($caisseOuverte['fond_initial'],2,',',' '); ?> DH</p>
    <p class="text-sm text-gray-600 mb-1">Total ventes : <?php echo number_format($totalVentes,2,',',' '); ?> DH</p>
    <p class="text-sm font-semibold mb-4" style="color:#0F172A;">Montant th?orique en caisse : <?php echo number_format($theorique,2,',',' '); ?> DH</p>
    <form method="post" action="">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Montant r?el compt? (DH)</label>
        <input type="number" step="0.01" min="0" name="montant_reel" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($montantReelValue); ?>" required>
      </div>
      <button type="submit" name="submit" value="Fermer" class="text-white px-4 py-2 rounded" style="background-color:#dc2626;" onclick="return confirm('Confirmer la fermeture de caisse ?');">Fermer la caisse</button>
    </form>
  </div>
<?php } else { ?>
  <div class="bg-white rounded shadow p-6 max-w-xl">
    <p class="text-gray-600">Aucune caisse ouverte.</p>
    <a href="../../controllers/caissier/caisse_ouvrir.php" class="inline-block mt-4 text-white px-4 py-2 rounded" style="background-color:#2563EB;">Ouvrir une caisse</a>
  </div>
<?php } ?>
<?php include('../../includes/footer_caissier.php'); ?>
