<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Réclamation</p>
        <h1 class="page-titre">Nouvelle réclamation</h1>
        <p class="page-sous">Décrivez votre demande, nous revenons vers vous rapidement.</p>
    </div>
    <div class="page-actions">
        <a class="bouton bouton--sm" href="../../controllers/client/reclamation_read.php"><span aria-hidden="true">←</span> Mes réclamations</a>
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
            <h2 class="panel-titre">Fiche demande</h2>
            <p class="panel-sous">Sujet clair, message détaillé</p>
        </div>
        <span class="etat etat--pointille">À envoyer</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="">
            <div class="champ-groupe">
                <label class="champ-label" for="sujet">Sujet</label>
                <input type="text" id="sujet" name="sujet" class="champ" value="<?php echo htmlspecialchars($sujetValue); ?>" required>
            </div>

            <div class="champ-groupe">
                <label class="champ-label" for="message">Message</label>
                <textarea id="message" name="message" class="champ" rows="4" required><?php echo htmlspecialchars($messageValue); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Envoyer" class="bouton bouton--primaire">Envoyer</button>
                <a href="../../controllers/client/reclamation_read.php" class="bouton bouton--ligne">Retour</a>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_client.php'); ?>
