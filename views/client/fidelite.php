<?php include('../../includes/header_client.php'); ?>

<div class="page-entete">
    <div>
        <p class="eyebrow">Espace client / Fidélité</p>
        <h1 class="page-titre">Votre carte à tampons</h1>
        <p class="page-sous">1 achat = 1 tampon · 10 tampons = 50 DH offerts.</p>
    </div>
    <?php if ($carte) { ?>
        <span class="tampon <?php echo $tampons >= 10 ? 'tampon--plein' : 'tampon--pointille'; ?>"><?php echo intval($tampons); ?> / 10</span>
    <?php } ?>
</div>

<?php if (!$carte) { ?>
    <div class="panel">
        <div class="panel-corps">
            <div class="empty-state">
                <p class="eyebrow">Aucune carte</p>
                <p>Votre carte de fidélité sera créée à votre premier achat en caisse.</p>
                <a class="bouton bouton--sm bouton--ligne" href="../../controllers/client/catalogue_read.php">Voir le catalogue <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="client-grille">
        <section class="carte-fidelite" aria-labelledby="titre-carte">
            <div class="carte-fidelite-entete">
                <div>
                    <p class="eyebrow">Cliente</p>
                    <h2 class="carte-fidelite-nom" id="titre-carte"><?php echo htmlspecialchars($_SESSION['user_nom']); ?></h2>
                </div>
                <span class="tampon tampon--pointille">Carte n° <?php echo htmlspecialchars($carte['code_carte']); ?></span>
            </div>

            <div class="tampons" role="list" aria-label="<?php echo intval($tampons); ?> tampons sur 10">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <span class="tampon-case <?php echo $i <= $tampons ? 'on' : ''; ?>" role="listitem" aria-label="Tampon <?php echo $i; ?> sur 10<?php echo $i <= $tampons ? ', gagné' : ', vide'; ?>"></span>
                <?php } ?>
            </div>

            <div class="carte-fidelite-pied">
                <span><span data-count="<?php echo intval($carte['points']); ?>">0</span> points</span>
                <?php if ($tampons >= 10) { ?>
                    <span><b>50 DH offerts</b> · à utiliser en caisse</span>
                <?php } else { ?>
                    <span>Plus que <b><?php echo 10 - intval($tampons); ?> tampon<?php echo (10 - intval($tampons)) > 1 ? 's' : ''; ?></b></span>
                <?php } ?>
            </div>
        </section>

        <div class="stack">
            <section class="panel">
                <header class="panel-entete">
                    <div>
                        <h3 class="panel-titre">Dernier achat</h3>
                        <p class="panel-sous"><?php echo $derniereVente ? date('d/m/Y · H:i', strtotime($derniereVente['date_vente'])) : 'Aucun achat enregistré'; ?></p>
                    </div>
                    <?php if ($derniereVente) { ?><span class="tampon tampon--sm tampon--plein">Payé</span><?php } ?>
                </header>
                <div class="panel-corps">
                    <?php if ($derniereVente) { ?>
                        <div class="pay-lignes" style="margin-top:0;">
                            <div class="pay-line"><span>Ticket</span><strong>#<?php echo str_pad(intval($derniereVente['id']), 4, '0', STR_PAD_LEFT); ?></strong></div>
                            <div class="pay-line"><span>Mode</span><strong><?php echo $derniereVente['mode'] === 'carte' ? 'Carte' : 'Espèces'; ?></strong></div>
                            <div class="pay-line"><span>Remise</span><strong><?php echo number_format($derniereVente['remise'], 2, ',', ' '); ?> DH</strong></div>
                        </div>
                        <div class="ticket-total">
                            <span class="ticket-total__label">Total</span>
                            <span class="ticket-total__valeur" style="font-size:1.7rem;"><?php echo number_format($derniereVente['total'], 2, ',', ' '); ?> <small>DH</small></span>
                        </div>
                        <a class="bouton bouton--sm bouton--ligne bouton--bloc" style="margin-top:12px;" href="../../controllers/client/ticket.php?vente_id=<?php echo intval($derniereVente['id']); ?>">Voir le ticket</a>
                    <?php } else { ?>
                        <p class="tiny mono muted">Votre premier ticket apparaîtra ici.</p>
                    <?php } ?>
                </div>
            </section>

            <section class="panel">
                <header class="panel-entete">
                    <div>
                        <h3 class="panel-titre">Prochaine récompense</h3>
                        <p class="panel-sous">50 DH offerts à 10 tampons</p>
                    </div>
                    <span class="etat etat--pointille"><?php echo intval($tampons); ?> / 10</span>
                </header>
                <div class="panel-corps">
                    <div class="jauge-blocs jauge-blocs--stamp jauge-blocs--lg" role="img" aria-label="<?php echo intval($tampons); ?> blocs sur 10">
                        <?php for ($i = 1; $i <= 10; $i++) { ?><i class="<?php echo $i <= $tampons ? 'plein' : ''; ?>"></i><?php } ?>
                    </div>
                    <p class="small muted" style="margin-top:10px;">
                        <?php if ($tampons >= 10) { ?>
                            Votre carte est complète : présentez-la en caisse pour bénéficier de 50 DH offerts.
                        <?php } else { ?>
                            Encore <?php echo 10 - intval($tampons); ?> achat<?php echo (10 - intval($tampons)) > 1 ? 's' : ''; ?> avant le bon de 50 DH. Le tampon est posé automatiquement à chaque ticket payé.
                        <?php } ?>
                    </p>
                </div>
                <footer class="panel-pied">Niveau <b class="mono"><?php echo htmlspecialchars($carte['niveau']); ?></b> · <?php echo intval($carte['points']); ?> points cumulés</footer>
            </section>

            <section class="panel panel--plat">
                <div class="panel-corps">
                    <p class="eyebrow">Niveaux</p>
                    <div class="pay-lignes">
                        <div class="pay-line"><span>Bronze</span><strong>&lt; 200 points</strong></div>
                        <div class="pay-line"><span>Argent</span><strong>200 points et +</strong></div>
                        <div class="pay-line"><span>Or</span><strong>500 points et +</strong></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
<?php } ?>

<p class="tiny mono muted" style="text-align:center; letter-spacing:.08em; margin-top:18px;">SELLIO · CARTE DE FIDÉLITÉ · AVANTAGES EN CAISSE · NON CUMULABLE AVEC UNE AUTRE OFFRE</p>

<?php include('../../includes/footer_client.php'); ?>
