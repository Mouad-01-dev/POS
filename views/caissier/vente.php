<?php include('../../includes/header_caissier.php'); ?>

<div class="counter">
    <section class="counter-gauche" aria-labelledby="titre-scan">
        <div>
            <p class="eyebrow">Poste de travail · <?php echo date('d/m/Y'); ?> · Caisse <?php echo $caisseOuverte ? 'ouverte' : 'fermée'; ?></p>
            <h1 class="counter-titre" id="titre-scan">Scanner <span>un article</span></h1>
        </div>

        <?php if (!empty($errorMesage)) { ?>
            <div class="auth-alert error" role="alert"><?php echo htmlspecialchars($errorMesage); ?></div>
        <?php } ?>
        <?php if (!$caisseOuverte) { ?>
            <div class="auth-alert warn" role="status">
                La caisse est fermée. Ouvrez-la pour encaisser une vente.
                <a class="bouton bouton--sm" href="../../controllers/caissier/caisse_ouvrir.php" style="margin-top:8px;">Ouvrir la caisse</a>
            </div>
        <?php } ?>

        <div class="scan-zone">
            <svg class="scan-icone" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                <path d="M4 5v14M7.5 5v10M11 5v14M14.5 5v10M18 5v14M21 5v10"/>
            </svg>
            <div class="faisceau" aria-hidden="true"></div>
            <input id="scanInput" name="scan_code" type="text" inputmode="numeric" autocomplete="off" spellcheck="false"
                   placeholder="SCANNER OU SAISIR UN CODE…" aria-label="Code-barres de l'article" autofocus>
        </div>

        <div class="scan-aide">
            <span id="scanMsg" class="scan-feedback" role="status">Entrée pour valider · le scan ajoute l'article.</span>
            <span><span class="touche">F2</span> espèces · <span class="touche">F9</span> carte · <span class="touche">F8</span> attente</span>
        </div>

        <section class="dernier-scan" aria-live="polite" aria-label="Dernier article scanné">
            <p class="eyebrow">Dernier article scanné</p>
            <p class="dernier-nom" id="lastName">—</p>
            <div class="dernier-bas">
                <span class="dernier-code" id="lastCode">Aucun code</span>
                <span class="dernier-prix" id="lastPrice">0,00 DH</span>
            </div>
        </section>

        <div class="counter-recherche">
            <input class="champ champ--lg" id="searchInput" type="search" placeholder="Rechercher un produit…" aria-label="Rechercher un produit">
            <button class="bouton bouton--lg" id="btnSearch" type="button">Chercher</button>
        </div>
        <div id="searchResults" class="search-results" aria-live="polite"></div>

        <div>
            <div class="catalogue-entete">
                <p class="eyebrow">Produits rapides</p>
                <span class="tiny mono muted">Cliquer pour ajouter</span>
            </div>
            <div class="tuiles" id="quickTiles">
                <?php foreach (array_slice($produits, 0, 6) as $p) { ?>
                    <button class="tuile" type="button" data-add-id="<?php echo intval($p['id']); ?>">
                        <span class="nom"><?php echo htmlspecialchars($p['nom']); ?></span>
                        <span class="prix"><?php echo number_format($p['prix_vente'], 2, ',', ' '); ?> DH</span>
                    </button>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="counter-droite-col" aria-labelledby="titre-ticket">
        <div class="ticket counter-ticket" id="ticket">
            <header class="ticket-entete">
                <div>
                    <p class="ticket-titre" id="titre-ticket">Ticket en cours</p>
                    <p class="ticket-sous"><?php echo date('d/m/Y'); ?> · <span data-clock>--:--:--</span></p>
                </div>
                <span class="tampon tampon--sm tampon--pointille" id="ticketStamp">En cours</span>
            </header>

            <div class="ticket-lignes" id="panierBody" aria-live="polite"></div>

            <div class="ticket-total">
                <span class="ticket-total__label">Total<br><span id="articleCount">0 article</span></span>
                <span class="ticket-total__valeur"><span id="totalAff">0,00</span> <small>DH</small></span>
            </div>

            <div class="ticket-pied">Merci · À bientôt chez Sellio</div>
        </div>

        <form method="post" action="" id="venteForm">
            <input type="hidden" name="panier_json" id="panier_json" value="[]">

            <div class="reglages">
                <div class="reglage">
                    <label for="clientId">Client fidélité</label>
                    <select id="clientId" name="client_id">
                        <option value="">— Sans client —</option>
                        <?php foreach ($clients as $cl) { ?>
                            <option value="<?php echo intval($cl['id']); ?>"><?php echo htmlspecialchars($cl['nom'] . ' (' . $cl['email'] . ')'); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="reglage reglage--duo">
                    <div>
                        <label for="remise">Remise (DH)</label>
                        <input type="number" step="0.01" min="0" id="remise" name="remise" value="0">
                    </div>
                    <div>
                        <label for="montantRecu">Reçu (DH)</label>
                        <input type="number" step="0.01" min="0" id="montantRecu" name="montant_recu" value="0">
                    </div>
                </div>

                <div class="reglage">
                    <label for="modePaiement">Mode</label>
                    <select id="modePaiement" name="mode_paiement">
                        <option value="especes">Espèces</option>
                        <option value="carte">Carte</option>
                    </select>
                </div>

                <div class="pay-lignes">
                    <div class="pay-line"><span>Sous-total</span><span id="sousTotal">0,00 DH</span></div>
                    <div class="pay-line"><span>Remise</span><span id="remiseAff">0,00 DH</span></div>
                    <div class="pay-line"><span>Monnaie à rendre</span><strong id="monnaieAff">0,00 DH</strong></div>
                </div>
            </div>

            <div class="paybar-total">
                <span>À encaisser</span>
                <span id="payTotal">0,00 DH</span>
            </div>

            <div class="paybar" aria-label="Moyens de paiement">
                <button class="bouton bouton--especes is-selected" type="button" id="payEspeces" data-pay="especes" data-shortcut="F2">
                    Espèces <span class="touche">F2</span>
                </button>
                <button class="bouton" type="button" id="payCarte" data-pay="carte" data-shortcut="F9">
                    Carte <span class="touche">F9</span>
                </button>
                <button class="bouton bouton--attente" type="button" id="payAttente" data-pay="attente" data-shortcut="F8">
                    En attente <span class="touche">F8</span>
                </button>
            </div>

            <div id="venteMsg" class="message-vente" role="status"></div>

            <button type="submit" name="valider_vente" id="btnValider" class="bouton bouton--primaire bouton--bloc bouton--lg" <?php if (!$caisseOuverte) echo 'disabled'; ?>>
                Encaisser la vente <span aria-hidden="true">→</span>
            </button>
            <button type="button" id="btnAnnuler" class="bouton bouton--papier bouton--bloc" style="margin-top:8px;">Vider le panier</button>
        </form>
    </section>
</div>

<script>
var PRODUITS = <?php echo json_encode($produits, JSON_UNESCAPED_UNICODE); ?>;
var CAISSE_OUVERTE = <?php echo $caisseOuverte ? 'true' : 'false'; ?>;
</script>
<?php include('../../includes/footer_caissier.php'); ?>
