<?php include('../../includes/header_caissier.php'); ?>

<div class="flex justify-between items-center mb-4">
  <div>
    <h1 class="text-2xl font-bold" style="color:#0F172A;">Nouvelle vente</h1>
    <p class="text-sm text-gray-500">Scanner un code-barres ou rechercher un produit. (Sans librairie JS)</p>
  </div>
  <div>
    <?php if ($caisseOuverte) { ?>
      <span class="badge badge-green">Caisse ouverte</span>
    <?php } else { ?>
      <span class="badge badge-red">Caisse ferm?e</span>
      <a class="text-sm underline ml-2" href="../../controllers/caissier/caisse_ouvrir.php">Ouvrir</a>
    <?php } ?>
  </div>
</div>

<?php if (!empty($errorMesage)) { ?><div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;"><?php echo htmlspecialchars($errorMesage); ?></div><?php } ?>
<?php if (!$caisseOuverte) { ?>
  <div class="mb-4 p-3 rounded text-sm text-white" style="background-color:#dc2626;">Vous devez ouvrir la caisse avant d'enregistrer une vente.</div>
<?php } ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Zone produits / scan -->
  <div class="lg:col-span-2">
    <div class="bg-white rounded shadow p-4 mb-4">
      <label class="block text-sm font-medium mb-1">Scan code-barres (focus automatique)</label>
      <input type="text" id="scanInput" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Scanner le code-barres puis Entr?e..." autocomplete="off">
      <p id="scanMsg" class="text-xs mt-2 text-gray-500">Raccourcis: F2 focus scan, F9 valider. Scan = ajout automatique (+1 si d?j? pr?sent) + bip.</p>
    </div>

    <div class="bg-white rounded shadow p-4 mb-4">
      <label class="block text-sm font-medium mb-1">Recherche manuelle (nom ou code)</label>
      <div class="flex gap-2">
        <input type="text" id="searchInput" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Ex: Lait ou 100000000013">
        <button type="button" id="btnSearch" class="text-white px-4 py-2 rounded" style="background-color:#2563EB;">Chercher</button>
      </div>
      <div id="searchResults" class="mt-3 space-y-2"></div>
    </div>

    <div class="bg-white rounded shadow p-4 overflow-x-auto">
      <h2 class="font-semibold mb-3" style="color:#0F172A;">Panier</h2>
      <table class="w-full text-sm table-simple">
        <thead>
          <tr class="text-left text-gray-500"><th>Produit</th><th>Prix</th><th>Qt?</th><th>Sous-total</th><th></th></tr>
        </thead>
        <tbody id="panierBody">
          <tr id="panierVide"><td colspan="5" class="py-3 text-gray-500">Panier vide.</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Zone paiement -->
  <div>
    <div class="bg-white rounded shadow p-4 sticky top-4">
      <h2 class="font-semibold mb-4" style="color:#0F172A;">Paiement</h2>

      <form method="post" action="" id="venteForm">
        <input type="hidden" name="panier_json" id="panier_json" value="[]">

        <div class="mb-3">
          <label class="block text-sm mb-1">Client (fid?lit?, optionnel)</label>
          <select id="clientId" name="client_id" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="">-- Sans client --</option>
            <?php foreach ($clients as $cl) { ?>
              <option value="<?php echo $cl['id']; ?>"><?php echo htmlspecialchars($cl['nom'] . ' (' . $cl['email'] . ')'); ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Remise (DH)</label>
          <input type="number" step="0.01" min="0" id="remise" name="remise" value="0" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Mode de paiement</label>
          <select id="modePaiement" name="mode_paiement" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="especes">Esp?ces</option>
            <option value="carte">Carte</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Montant re?u (DH)</label>
          <input type="number" step="0.01" min="0" id="montantRecu" name="montant_recu" value="0" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="border-t pt-3 text-sm space-y-1">
          <div class="flex justify-between"><span>Sous-total</span><span id="sousTotal">0.00 DH</span></div>
          <div class="flex justify-between"><span>Remise</span><span id="remiseAff">0.00 DH</span></div>
          <div class="flex justify-between font-bold text-lg" style="color:#0F172A;"><span>Total</span><span id="totalAff">0.00 DH</span></div>
          <div class="flex justify-between"><span>Monnaie</span><span id="monnaieAff">0.00 DH</span></div>
        </div>

        <div id="venteMsg" class="mt-3 text-sm"></div>

        <button type="submit" name="valider_vente" id="btnValider" class="w-full mt-4 text-white px-4 py-3 rounded font-semibold" style="background-color:#16a34a;" <?php if(!$caisseOuverte) echo 'disabled'; ?>>Valider la vente (F9)</button>
        <button type="button" id="btnAnnuler" class="w-full mt-2 px-4 py-2 rounded border">Vider le panier</button>
      </form>
    </div>
  </div>
</div>

<script>
var PRODUITS = <?php echo json_encode($produits, JSON_UNESCAPED_UNICODE); ?>;
var CAISSE_OUVERTE = <?php echo $caisseOuverte ? 'true' : 'false'; ?>;
</script>
<script src="../../assets/js/caissier.js"></script>
<?php include('../../includes/footer_caissier.php'); ?>
