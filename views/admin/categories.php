<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Catalogue</p>
        <h2 class="page-titre">Catégories</h2>
        <p class="page-sous">Classement des produits par rayon.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($categories); ?> catégories</span>
        <a href="../../controllers/admin/categorie_create.php" class="bouton bouton--sm bouton--primaire">+ Ajouter une catégorie</a>
    </div>
</div>

<?php if (isset($_SESSION['flash_error'])) { ?>
    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
<?php } ?>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Rayons du magasin</h3>
            <p class="panel-sous">Chaque produit est rattaché à une catégorie</p>
        </div>
        <span class="etat etat--pointille">Catalogue</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th class="actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat) { ?>
                    <tr>
                        <td class="idx"><?php echo str_pad(intval($cat['id']), 3, '0', STR_PAD_LEFT); ?></td>
                        <td><strong><?php echo htmlspecialchars($cat['nom']); ?></strong></td>
                        <td class="muted"><?php echo htmlspecialchars($cat['description']); ?></td>
                        <td class="actions">
                            <a href="../../controllers/admin/categorie_update.php?idUpdated=<?php echo $cat['id']; ?>" class="bouton bouton--sm bouton--ligne">Modifier</a>
                            <a href="../../controllers/admin/categorie_delete.php?idDeleted=<?php echo $cat['id']; ?>"
                               onclick="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');"
                               class="bouton bouton--sm bouton--ligne" style="border-style:dashed;">Supprimer</a>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (count($categories) == 0) { ?>
                        <tr><td colspan="4"><div class="empty-state">Aucune catégorie enregistrée.</div></td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre tenu à jour · <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_admin.php'); ?>
