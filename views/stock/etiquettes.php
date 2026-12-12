<?php include('../../includes/header_stock.php'); ?>
<link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39&display=swap" rel="stylesheet">

<div class="page-entete">
    <div>
        <p class="eyebrow">L'étagère / Étiquettes</p>
        <h2 class="page-titre">Étiquettes produits</h2>
        <p class="page-sous">Prix et code-barres à coller sur les rayons.</p>
    </div>
    <div class="page-actions no-print">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($produits); ?> étiquette<?php echo count($produits) > 1 ? 's' : ''; ?></span>
        <button type="button" onclick="window.print()" class="bouton bouton--sm bouton--primaire">Imprimer</button>
    </div>
</div>

<section class="panel no-print">
    <div class="panel-corps">
        <div class="champ-groupe" style="max-width:420px;">
            <label class="champ-label" for="searchTable">Rechercher un produit</label>
            <input type="search" id="searchTable" class="champ" placeholder="Nom ou code-barres…" aria-label="Rechercher un produit à imprimer">
        </div>
        <p class="champ-note">Le filtre agit sur les étiquettes affichées ; l'impression reprend la sélection visible.</p>
    </div>
</section>

<?php if (count($produits) == 0) { ?>
    <div class="panel">
        <div class="empty-state">
            <?php echo sellio_icon('tag'); ?>
            <div>Aucun produit à étiqueter.</div>
        </div>
    </div>
<?php } else { ?>
    <div class="etiquettes etiquettes-print" id="zoneEtiquettes">
        <?php foreach ($produits as $p) { ?>
            <article class="etiquette etiquette-rayon">
                <div class="etiquette__haut">
                    <span class="etiquette__nom"><?php echo htmlspecialchars($p['nom']); ?></span>
                </div>
                <span class="etiquette__prix"><?php echo number_format($p['prix_vente'], 2, ',', ' '); ?> <small>DH</small></span>
                <div aria-hidden="true" style="font-family:'Libre Barcode 39', cursive; font-size:38px; line-height:1; margin:6px 0;">*<?php echo htmlspecialchars($p['code_barres']); ?>*</div>
                <span class="etiquette__meta">
                    <span class="mono"><?php echo htmlspecialchars($p['code_barres']); ?></span>
                    <span>SELLIO</span>
                </span>
            </article>
        <?php } ?>
    </div>
<?php } ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var search = document.getElementById('searchTable');
    var zone = document.getElementById('zoneEtiquettes');
    if (!search || !zone) { return; }

    search.addEventListener('input', function () {
        var valeur = search.value.toLowerCase().trim();
        zone.querySelectorAll('.etiquette-rayon').forEach(function (carte) {
            carte.style.display = (!valeur || carte.textContent.toLowerCase().indexOf(valeur) > -1) ? '' : 'none';
        });
    });
});
</script>

<?php include('../../includes/footer_stock.php'); ?>
