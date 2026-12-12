<?php include('../../includes/header_admin.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Registre / Journal</p>
        <h2 class="page-titre">Journal d'activité</h2>
        <p class="page-sous">Historique des actions effectuées dans l'application.</p>
    </div>
    <div class="page-actions">
        <span class="tampon tampon--sm tampon--pointille"><?php echo count($journaux); ?> entrées</span>
    </div>
</div>

<section class="panel">
    <header class="panel-entete">
        <div>
            <h3 class="panel-titre">Traces d'activité</h3>
            <p class="panel-sous">Date, utilisateur, action et adresse IP</p>
        </div>
        <span class="etat etat--pointille">Audit</span>
    </header>

    <div class="panel-corps">
        <div class="cluster" style="margin-bottom:12px;">
            <input type="search" id="searchTable" class="champ" placeholder="Rechercher dans le journal…"
                   aria-label="Rechercher dans le journal" style="max-width:360px;">
            <span class="tiny mono muted">Filtre instantané</span>
        </div>

        <div class="registre-wrap">
            <table class="registre" id="dataTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Détails</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($journaux) == 0) { ?>
                        <tr><td colspan="5"><div class="empty-state">Aucune action enregistrée.</div></td></tr>
                    <?php } ?>
                    <?php foreach ($journaux as $j) { ?>
                    <tr>
                        <td class="mono tiny"><?php echo htmlspecialchars($j['date_action']); ?></td>
                        <td><strong><?php echo htmlspecialchars($j['utilisateur_nom']); ?></strong></td>
                        <td><span class="etat"><?php echo htmlspecialchars($j['action']); ?></span></td>
                        <td class="muted"><?php echo htmlspecialchars($j['details']); ?></td>
                        <td class="mono tiny muted"><?php echo htmlspecialchars($j['ip']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="panel-pied">Journal consulté à <span data-clock>--:--:--</span></footer>
</section>

<?php include('../../includes/footer_admin.php'); ?>
