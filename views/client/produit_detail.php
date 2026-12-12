<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Boutique / <?php echo htmlspecialchars($produit['categorie_nom'] ? $produit['categorie_nom'] : 'Produit'); ?></p>
        <h1 class="page-titre"><?php echo htmlspecialchars($produit['nom']); ?></h1>
        <p class="page-sous">Prix TTC · <?php echo htmlspecialchars($produit['code_barres']); ?></p>
    </div>
    <div class="page-actions">
        <a class="bouton bouton--sm" href="../../controllers/client/catalogue_read.php"><span aria-hidden="true">←</span> Retour catalogue</a>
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
        <div class="fiche-produit-visuel">
            <?php if (!empty($produit['image'])) { ?>
                <img src="../../<?php echo htmlspecialchars($produit['image']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>">
            <?php } else { ?>
                <span class="tiny mono muted">Aucune image</span>
            <?php } ?>
        </div>
        <div class="panel-corps">
            <div class="pay-lignes" style="margin-top:0;">
                <div class="pay-line"><span>Code-barres</span><strong><?php echo htmlspecialchars($produit['code_barres']); ?></strong></div>
                <div class="pay-line"><span>Catégorie</span><strong><?php echo htmlspecialchars($produit['categorie_nom'] ? $produit['categorie_nom'] : 'Sans catégorie'); ?></strong></div>
                <div class="pay-line">
                    <span>Disponibilité</span>
                    <strong>
                        <?php if (intval($produit['stock']) > 0) { ?>
                            <?php echo intval($produit['stock']); ?> en stock
                        <?php } else { ?>
                            Rupture
                        <?php } ?>
                    </strong>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <header class="panel-entete">
            <div>
                <h2 class="panel-titre">Fiche article</h2>
                <p class="panel-sous">Prix et évaluation client</p>
            </div>
            <?php if (intval($produit['stock']) > 0) { ?>
                <span class="etat etat--pointille">Disponible</span>
            <?php } else { ?>
                <span class="tampon tampon--sm tampon--plein">Rupture</span>
            <?php } ?>
        </header>

        <div class="panel-corps">
            <span class="etiquette__prix" style="font-size:clamp(2rem, 5vw, 3rem);"><?php echo number_format($produit['prix_vente'], 2, ',', ' '); ?> <small>DH</small></span>

            <div class="avis-entete" style="margin-top:14px;">
                <span class="etoiles" aria-label="<?php echo count($avis) > 0 ? number_format($moy, 1, ',', ' ') . ' sur 5' : 'Aucun avis'; ?>">
                    <?php
                    $etoilesPleines = intval(round($moy));
                    echo str_repeat('★', max(0, $etoilesPleines));
                    if ($etoilesPleines < 5) { echo '<span>' . str_repeat('☆', 5 - $etoilesPleines) . '</span>'; }
                    ?>
                </span>
                <span class="tiny mono muted"><?php echo number_format($moy, 1, ',', ' '); ?>/5 · <?php echo count($avis); ?> avis</span>
            </div>

            <form method="post" action="" style="margin-top:18px;">
                <button type="submit" name="toggle_favori" value="1" class="bouton bouton--ligne bouton--bloc">
                    <?php echo $estFavori ? '★ Retirer des favoris' : '☆ Ajouter aux favoris'; ?>
                </button>
            </form>
        </div>

        <footer class="panel-pied">Prix en dirhams · TVA incluse</footer>
    </section>
</div>

<div class="duo-grid">
    <section class="panel">
        <header class="panel-entete">
            <div>
                <h2 class="panel-titre">Laisser un avis</h2>
                <p class="panel-sous">Votre note aide les autres clients</p>
            </div>
        </header>
        <div class="panel-corps">
            <form method="post" action="">
                <div class="champ-groupe">
                    <span class="champ-label" id="noteLabel">Note</span>
                    <div class="etoiles-saisie" id="starRating" role="group" aria-labelledby="noteLabel">
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                            <span class="star is-on" role="button" tabindex="0" data-value="<?php echo $i; ?>"
                                  aria-label="<?php echo $i; ?> étoile<?php echo $i > 1 ? 's' : ''; ?>">★</span>
                        <?php } ?>
                    </div>
                    <input type="hidden" name="note" id="noteInput" value="5">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="commentaire">Commentaire</label>
                    <textarea id="commentaire" name="commentaire" class="champ" rows="3" required></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit_avis" value="1" class="bouton bouton--primaire">Publier l'avis</button>
                </div>
            </form>
        </div>
    </section>

    <section class="panel">
        <header class="panel-entete">
            <div>
                <h2 class="panel-titre">Avis clients</h2>
                <p class="panel-sous"><?php echo count($avis); ?> avis publié<?php echo count($avis) > 1 ? 's' : ''; ?></p>
            </div>
            <span class="etat etat--pointille"><?php echo number_format($moy, 1, ',', ' '); ?>/5</span>
        </header>
        <div class="panel-corps">
            <?php if (count($avis) == 0) { ?>
                <div class="empty-state">Aucun avis pour le moment.</div>
            <?php } ?>
            <?php foreach ($avis as $a) { ?>
                <article class="avis-item">
                    <div class="avis-entete">
                        <strong><?php echo htmlspecialchars($a['client_nom']); ?></strong>
                        <span class="etoiles">
                            <?php
                            $noteAvis = intval($a['note']);
                            echo str_repeat('★', max(0, $noteAvis));
                            if ($noteAvis < 5) { echo '<span>' . str_repeat('☆', 5 - $noteAvis) . '</span>'; }
                            ?>
                        </span>
                    </div>
                    <p class="small" style="margin-top:4px;"><?php echo htmlspecialchars($a['commentaire']); ?></p>
                    <p class="tiny mono muted" style="margin-top:4px;"><?php echo htmlspecialchars($a['date_avis']); ?></p>
                </article>
            <?php } ?>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var stars = Array.prototype.slice.call(document.querySelectorAll('#starRating .star'));
    var input = document.getElementById('noteInput');
    var note = parseInt(input.value, 10) || 5;

    function paint(v) {
        stars.forEach(function (star) {
            var on = parseInt(star.dataset.value, 10) <= v;
            star.classList.toggle('is-on', on);
            star.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
    }

    function choisir(star) {
        note = parseInt(star.dataset.value, 10);
        input.value = note;
        paint(note);
    }

    paint(note);
    stars.forEach(function (star) {
        star.addEventListener('click', function () { choisir(star); });
        star.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                choisir(star);
            }
        });
    });
});
</script>

<?php include('../../includes/footer_client.php'); ?>
