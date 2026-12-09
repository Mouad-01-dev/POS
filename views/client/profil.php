<?php include('../../includes/header_client.php'); ?>
<div class="mb-6"><h1 class="text-2xl font-bold" style="color:#0F172A;">Mon profil</h1></div>
<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!empty($successMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#16a34a;"><?php echo htmlspecialchars($successMesage); ?></div><?php } ?>
<div class="bg-white rounded shadow p-6 max-w-xl">
  <form method="post" action="">
    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Nom</label>
      <input type="text" name="nom" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($nomValue); ?>" required>
    </div>
    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Email</label>
      <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2" value="<?php echo htmlspecialchars($emailValue); ?>" required>
    </div>
    <div class="mb-6">
      <label class="block text-sm font-medium mb-1">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
      <input type="password" name="password" class="w-full border border-gray-300 rounded px-3 py-2">
    </div>
    <button type="submit" name="submit" value="Enregistrer" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Enregistrer</button>
  </form>
</div>
<?php include('../../includes/footer_client.php'); ?>
