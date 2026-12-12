<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Maintenance</p>
        <h2 class="page-titre">Sauvegarde de la base</h2>
        <p class="page-sous">Générer une sauvegarde SQL (structure + données).</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille">sellio_db</span>
    </div>
</div>

<section class="panel form-etroit">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Export SQL</h3>
            <p class="panel-sous">Archive téléchargée sur votre poste</p>
        </div>
        <?php echo sellio_icon('database'); ?>
    </header>

    <div class="panel-corps">
        <p class="small muted">La sauvegarde contient la structure des tables et l'ensemble des données de la base <strong>sellio_db</strong>.</p>

        <div class="form-actions">
            <form method="post" action="">
                <button type="submit" name="submit" value="Sauvegarder" class="bouton bouton--primaire">Générer la sauvegarde SQL</button>
            </form>
        </div>
    </div>

    <footer class="panel-pied">À conserver hors du serveur · <span data-date><?php echo date('d/m/Y'); ?></span></footer>
</section>

<?php include('../../includes/footer_admin.php'); ?>
