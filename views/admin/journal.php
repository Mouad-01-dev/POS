<?php include('../../includes/header_admin.php'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#0F172A;">Journal d'activit?</h1>
        <p class="text-sm text-gray-500">Historique des actions effectu?es dans l'application</p>
    </div>
</div>

<div class="bg-white rounded shadow p-4 mb-4">
    <input type="text" id="searchTable" placeholder="Rechercher dans le journal..." class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 text-sm">
</div>

<div class="bg-white rounded shadow p-4 overflow-x-auto">
    <table class="w-full text-sm table-simple" id="dataTable">
        <thead>
            <tr class="text-left text-gray-500">
                <th>Date</th>
                <th>Utilisateur</th>
                <th>Action</th>
                <th>D?tails</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($journaux) == 0) { ?>
                <tr><td colspan="5" class="py-3 text-gray-500">Aucune action enregistr?e.</td></tr>
            <?php } ?>
            <?php foreach ($journaux as $j) { ?>
            <tr>
                <td class="py-2"><?php echo htmlspecialchars($j['date_action']); ?></td>
                <td><?php echo htmlspecialchars($j['utilisateur_nom']); ?></td>
                <td><?php echo htmlspecialchars($j['action']); ?></td>
                <td><?php echo htmlspecialchars($j['details']); ?></td>
                <td><?php echo htmlspecialchars($j['ip']); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer_admin.php'); ?>
