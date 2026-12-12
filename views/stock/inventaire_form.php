<?php include('../../includes/header_stock.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Inventaire</p>
        <h2 class="page-titre">Nouvel inventaire</h2>
        <p class="page-sous">Scannez un produit, puis saisissez le stock réel compté.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/stock/inventaire_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour au registre</a>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>
<?php if (!empty($successMesage)) { ?>
    <div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<div class="duo-grid">
    <section class="panel">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Scan code-barres</h3>
                <p class="panel-sous">Le produit est sélectionné automatiquement</p>
            </div>
            <?php echo sellio_icon('scan'); ?>
        </header>
        <div class="panel-corps">
            <div class="champ-groupe">
                <label class="champ-label" for="scanInventaire">Scanner ici puis Entrée</label>
                <input type="text" id="scanInventaire" class="champ champ--mono" placeholder="Code-barres…" autocomplete="off">
            </div>
            <p id="scanMsg" class="scan-note" aria-live="polite"></p>
        </div>
    </section>

    <section class="panel">
        <header class="panel-entete">
            <div>
                <h3 class="panel-titre">Comptage</h3>
                <p class="panel-sous">Stock système et stock physique</p>
            </div>
            <span class="etat etat--pointille">Contrôle</span>
        </header>

        <div class="panel-corps">
            <form method="post" action="">
                <div class="champ-groupe">
                    <label class="champ-label" for="produitSelect">Produit</label>
                    <select name="produit_id" id="produitSelect" class="champ" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($produits as $p) { ?>
                            <option value="<?php echo intval($p['id']); ?>" data-stock="<?php echo intval($p['stock']); ?>" data-code="<?php echo htmlspecialchars($p['code_barres']); ?>" <?php if ($produitIdValue == $p['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($p['nom'] . ' (' . $p['code_barres'] . ') - Stock: ' . $p['stock']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="stockTheorique">Stock théorique (système)</label>
                    <input type="text" id="stockTheorique" class="champ champ--mono" value="<?php echo htmlspecialchars($stockTheoriqueAffiche); ?>" readonly>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="stock_reel">Stock réel compté</label>
                    <input type="number" id="stock_reel" name="stock_reel" min="0" class="champ champ--mono champ--lg" value="<?php echo htmlspecialchars($stockReelValue); ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                    <a href="../../controllers/stock/inventaire_read.php" class="bouton bouton--ligne">Retour</a>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var scanInput = document.getElementById('scanInventaire');
    var select = document.getElementById('produitSelect');
    var stockTheo = document.getElementById('stockTheorique');
    var scanMsg = document.getElementById('scanMsg');

    if (select) {
        select.addEventListener('change', function () {
            var opt = select.options[select.selectedIndex];
            stockTheo.value = opt.getAttribute('data-stock') || '';
        });
        var opt = select.options[select.selectedIndex];
        if (opt) { stockTheo.value = opt.getAttribute('data-stock') || stockTheo.value; }
    }

    if (scanInput) {
        scanInput.focus();
        scanInput.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') { return; }
            e.preventDefault();
            var code = scanInput.value.trim();
            var trouve = false;
            for (var i = 0; i < select.options.length; i++) {
                if (select.options[i].getAttribute('data-code') === code) {
                    select.selectedIndex = i;
                    stockTheo.value = select.options[i].getAttribute('data-stock') || '';
                    trouve = true;
                    break;
                }
            }
            scanMsg.className = 'scan-note ' + (trouve ? 'is-ok' : 'is-error');
            scanMsg.textContent = trouve ? 'Produit trouvé.' : 'Produit introuvable.';
            scanInput.value = '';
        });
    }
});
</script>

<?php include('../../includes/footer_stock.php'); ?>
