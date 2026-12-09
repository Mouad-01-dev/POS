<?php include('../../includes/header_admin.php'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#0F172A;">Sauvegarde de la base</h1>
    <p class="text-sm text-gray-500">G?n?rer une sauvegarde SQL (structure + donn?es).</p>
</div>

<div class="bg-white rounded shadow p-6 max-w-xl">
    <p class="text-sm text-gray-600 mb-4">Cliquez sur le bouton ci-dessous pour g?n?rer et t?l?charger une sauvegarde de la base <strong>sellio_db</strong>.</p>
    <form method="post" action="">
        <button type="submit" name="submit" value="Sauvegarder" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">G?n?rer la sauvegarde SQL</button>
    </form>
</div>

<?php include('../../includes/footer_admin.php'); ?>
