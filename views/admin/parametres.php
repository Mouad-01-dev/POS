<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Réglages</p>
        <h2 class="page-titre">Paramètres du magasin</h2>
        <p class="page-sous">Informations générales utilisées sur les tickets et l'interface.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille">Configuration</span>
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
            <h3 class="panel-titre">Identité du point de vente</h3>
            <p class="panel-sous">Affichée sur les tickets et dans l'application</p>
        </div>
        <span class="etat etat--pointille">Boutique</span>
    </header>

    <div class="panel-corps">
        <form method="post" action="" enctype="multipart/form-data">
            <div class="form-grid form-grid--2">
                <div class="champ-groupe">
                    <label class="champ-label" for="nom_magasin">Nom du magasin</label>
                    <input type="text" id="nom_magasin" name="nom_magasin" class="champ" value="<?php echo htmlspecialchars($nomValue); ?>" required>
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" class="champ" value="<?php echo htmlspecialchars($telephoneValue); ?>">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" class="champ" value="<?php echo htmlspecialchars($adresseValue); ?>">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="devise">Devise</label>
                    <input type="text" id="devise" name="devise" class="champ" value="<?php echo htmlspecialchars($deviseValue); ?>">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="taux_tva">Taux TVA (%)</label>
                    <input type="number" step="0.01" id="taux_tva" name="taux_tva" class="champ champ--mono" value="<?php echo htmlspecialchars($tvaValue); ?>">
                </div>

                <div class="champ-groupe">
                    <label class="champ-label" for="logo">Logo</label>
                    <input type="file" id="logo" name="logo" class="champ">
                    <?php if (!empty($logoValue)) { ?>
                        <p class="champ-note">Logo actuel : <?php echo htmlspecialchars($logoValue); ?></p>
                    <?php } ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" value="Enregistrer" class="bouton bouton--primaire">Enregistrer</button>
            </div>
        </form>
    </div>
</section>

<?php include('../../includes/footer_admin.php'); ?>
