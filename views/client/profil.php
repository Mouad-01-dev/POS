<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Profil</p>
        <h1 class="page-titre">Mon profil</h1>
        <p class="page-sous">Vos coordonnées et votre accès au compte.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo htmlspecialchars($_SESSION['user_nom']); ?></span>
    </div>
</div>

<?php if (!empty($errorMesage)) { ?>
    <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
<?php } ?>
<?php if (!empty($successMesage)) { ?>
    <div class="auth-alert success" role="status"><?php echo htmlspecialchars($successMesage); ?></div>
<?php } ?>

<section class="panel form-etroit">
    <header class="panel-entete">
        <div>
            <h2 class="panel-titre">Fiche client</h2>
            <p class="panel-sous">Modifiez vos informations personnelles</p>
        </div>
        <span class="avatar" aria-hidden="true"><?php echo htmlspecialchars($sellioInitials); ?></span>
    </header>

    <div class="panel-corps">
        <form method="post" action="">
            <div class="champ-groupe">
                <label class="champ-label" for="nom">Nom</label>
                <input type="text" id="nom" name="nom" class="champ" value="<?php echo htmlspecialchars($nomValue); ?>" required>
            </div>

            <div class="champ-groupe">
                <label class="champ-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="champ" value="<?php echo htmlspecialchars($emailValue); ?>" required>
            </div>

            <div class="champ-groupe">
                <label class="champ-label" for="password">Nouveau mot de passe · laisser vide pour ne pas changer</label>
                <input type="password" id="password" name="password" class="champ" autocomplete="new-password">
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_client.php'); ?>
