<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Comptes</p>
        <h2 class="page-titre"><?php echo (!empty($id)) ? 'Modifier un utilisateur' : 'Ajouter un utilisateur'; ?></h2>
        <p class="page-sous">Renseignez l'identité, l'accès et le rôle du compte.</p>
    </div>
    <div class="page-actions">
        <a href="../../controllers/admin/utilisateur_read.php" class="bouton bouton--sm"><span aria-hidden="true">←</span> Retour au registre</a>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>

<?php if (!empty($successMesage)) { ?>
    <div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<section class="panel form-large">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Fiche du compte</h3>
            <p class="panel-sous"><?php echo (!empty($id)) ? 'Mise à jour n° ' . intval($id) : 'Nouvelle inscription'; ?></p>
        </div>
        <span class="tampon tampon--sm tampon--pointille">Accès</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="">
            <?php if (!empty($id)) { ?>
                <input type="hidden" name="id" value="<?php echo intval($id); ?>">
            <?php } ?>

            <div class="form-grid form-grid--2">
                <div class="champ-groupe">
                    <label class="champ-label" for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="champ" value="<?php echo htmlspecialchars($nomValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="champ" value="<?php echo htmlspecialchars($emailValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="password">Mot de passe <?php echo (!empty($id)) ? '· laisser vide pour ne pas changer' : ''; ?></label>
                    <input type="password" id="password" name="password" class="champ" <?php echo (empty($id)) ? 'required' : ''; ?>>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="role">Rôle</label>
                    <select name="role" id="role" class="champ">
                        <option value="admin" <?php if ($roleValue == 'admin') echo 'selected'; ?>>Administrateur</option>
                        <option value="stock" <?php if ($roleValue == 'stock') echo 'selected'; ?>>Gestionnaire de stock</option>
                        <option value="caissier" <?php if ($roleValue == 'caissier') echo 'selected'; ?>>Caissier</option>
                        <option value="client" <?php if ($roleValue == 'client') echo 'selected'; ?>>Client</option>
                    </select>
                </div>
            </div>

            <div class="champ-groupe">
                <label class="checkline">
                    <input type="checkbox" name="actif" value="1" <?php if (intval($actifValue) == 1) echo 'checked'; ?>>
                    <span>Compte actif · autorisé à se connecter</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
                <a href="../../controllers/admin/utilisateur_read.php" class="bouton bouton--ligne">Annuler</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_admin.php'); ?>
