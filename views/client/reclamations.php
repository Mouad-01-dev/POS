<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Réclamations</p>
        <h1 class="page-titre">Mes réclamations</h1>
        <p class="page-sous">Suivi de vos demandes adressées au magasin.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($reclamations); ?> demande<?php echo count($reclamations) > 1 ? 's' : ''; ?></span>
        <a class="bouton bouton--sm bouton--primaire" href="../../controllers/client/reclamation_create.php">+ Nouvelle réclamation</a>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h2 class="panel-titre">Registre des demandes</h2>
            <p class="panel-sous">Date, sujet, message et statut</p>
        </div>
        <span class="etat etat--pointille">Service client</span>
    </header>

    <div class="panel-corps panel-corps--sec">
        <div class="registre-wrap">
            <table class="registre">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Sujet</th>
                        <th>Message</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($reclamations) == 0) { ?>
                        <tr><td colspan="4"><div class="empty-state">Aucune réclamation enregistrée.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($reclamations as $r) {
                        $statut = strtolower($r['statut']);
                        $estTraite = ($statut === 'traite' || $statut === 'traitée' || $statut === 'resolu' || $statut === 'résolu');
                    ?>
                        <tr>
                            <td class="mono tiny"><?php echo htmlspecialchars($r['date_reclamation']); ?></td>
                            <td><strong><?php echo htmlspecialchars($r['sujet']); ?></strong></td>
                            <td class="muted"><?php echo htmlspecialchars($r['message']); ?></td>
                            <td>
                                <?php if ($estTraite) { ?>
                                    <span class="tampon tampon--sm tampon--plein">Traité</span>
                                <?php } else { ?>
                                    <span class="tampon tampon--sm tampon--pointille">En attente</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Registre consulté à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_client.php'); ?>
