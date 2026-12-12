<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Comptes</p>
        <h2 class="page-titre">Utilisateurs</h2>
        <p class="page-sous">Administrateurs, gestionnaires de stock, caissiers et clients.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($utilisateurs); ?> comptes</span>
        <a href="../../controllers/admin/utilisateur_create.php" class="bouton bouton--sm bouton--primaire">+ Ajouter un utilisateur</a>
    </div>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] == 'self') { ?>
    <div class="auth-alert error" role="alert">Vous ne pouvez pas supprimer votre propre compte.</div>
<?php } ?>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Registre des comptes</h3>
            <p class="panel-sous">Recherche instantanée sur le nom, l'email ou le rôle</p>
        </div>
        <span class="etat etat--pointille">Équipe Sellio</span>
    </header>

    <div class="panel-corps">
        <div class="cluster" style="margin-bottom:12px;">
            <input type="search" id="searchTable" class="champ" placeholder="Rechercher un utilisateur…"
                   aria-label="Rechercher un utilisateur" style="max-width:360px;">
            <span class="tiny mono muted">Filtre instantané</span>
        </div>

        <div class="registre-wrap">
            <table class="registre" id="dataTable">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Actif</th>
                        <th>Tentatives</th>
                        <th>Dernière connexion</th>
                        <th class="actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $u) { ?>
                    <tr>
                        <td class="idx"><?php echo str_pad(intval($u['id']), 3, '0', STR_PAD_LEFT); ?></td>
                        <td><strong><?php echo htmlspecialchars($u['nom']); ?></strong></td>
                        <td class="mono"><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><span class="etat"><?php echo htmlspecialchars($u['role']); ?></span></td>
                        <td>
                            <?php if (intval($u['actif']) == 1) { ?>
                                <span class="etat etat--plein">Actif</span>
                            <?php } else { ?>
                                <span class="tampon tampon--sm tampon--encre">Inactif</span>
                            <?php } ?>
                        </td>
                        <td class="mono"><?php echo intval($u['tentatives']); ?></td>
                        <td class="mono tiny muted"><?php echo htmlspecialchars($u['derniere_connexion']); ?></td>
                        <td class="actions">
                            <a href="../../controllers/admin/utilisateur_update.php?idUpdated=<?php echo $u['id']; ?>" class="bouton bouton--sm bouton--ligne">Modifier</a>
                            <a href="../../controllers/admin/utilisateur_toggle.php?id=<?php echo $u['id']; ?>" class="bouton bouton--sm bouton--ligne">
                                <?php echo (intval($u['actif']) == 1) ? 'Désactiver' : 'Activer'; ?>
                            </a>
                            <a href="../../controllers/admin/utilisateur_delete.php?idDeleted=<?php echo $u['id']; ?>"
                               onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');"
                               class="bouton bouton--sm bouton--ligne" style="border-style:dashed;">Supprimer</a>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (count($utilisateurs) == 0) { ?>
                        <tr><td colspan="8"><div class="empty-state">Aucun compte enregistré.</div></td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre tenu à jour · <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_admin.php'); ?>
