<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?php echo intval($vente['id']); ?> — Sellio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="../../assets/js/ui.js" defer></script>
</head>
<body>
<a class="skip-link" href="#ticketFinal">Aller au ticket</a>

<?php
$modeLabel = 'Espèces';
if ($paiement && $paiement['mode'] === 'carte') { $modeLabel = 'Carte'; }
$nbArticles = 0;
foreach ($lignes as $l) { $nbArticles += intval($l['quantite']); }
?>

<main class="ticket-page">
    <div class="ticket-bar no-print">
        <div>
            <p class="eyebrow">Vente <?php echo str_pad(intval($vente['id']), 4, '0', STR_PAD_LEFT); ?> · Caisse <?php echo intval($vente['caisse_id']); ?></p>
            <h1 class="page-titre">Ticket imprimé</h1>
            <p class="page-sous">
                <?php echo number_format($vente['total'], 2, ',', ' '); ?> DH ·
                <?php echo htmlspecialchars($modeLabel); ?> ·
                <?php echo date('d/m/Y', strtotime($vente['date_vente'])); ?> ·
                <span data-clock>--:--:--</span>
            </p>
        </div>

        <div class="cluster">
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'client') { ?>
                <a class="bouton bouton--sm" href="../../controllers/client/achat_read.php"><span aria-hidden="true">←</span> Mes achats</a>
            <?php } else { ?>
                <a class="bouton bouton--sm" href="../../controllers/caissier/vente.php"><span aria-hidden="true">←</span> Caisse</a>
            <?php } ?>
            <button class="bouton bouton--sm" id="replayBtn" type="button">Rejouer</button>
            <button class="bouton bouton--sm bouton--primaire" id="printBtn" type="button">Imprimer</button>
        </div>
    </div>

    <div class="ticket-scene">
        <article class="ticket-print" id="ticketFinal" aria-label="Ticket de vente <?php echo intval($vente['id']); ?>">
            <div class="center print-ligne" data-print-line>
                <p class="eyebrow">Sellio · Caisse <?php echo intval($vente['caisse_id']); ?></p>
                <p class="ticket-titre" style="margin-top:4px;">Ticket <?php echo str_pad(intval($vente['id']), 4, '0', STR_PAD_LEFT); ?></p>
                <p class="tiny mono muted"><?php echo date('d/m/Y H:i', strtotime($vente['date_vente'])); ?></p>
                <p class="tiny mono muted">Caissier · <?php echo htmlspecialchars($vente['caissier_nom']); ?></p>
                <p class="tiny mono muted">Client · <?php echo htmlspecialchars($vente['client_nom'] ? $vente['client_nom'] : 'Vente comptoir'); ?></p>
            </div>

            <hr class="rule" style="margin:12px 0;">

            <?php foreach ($lignes as $l) { $st = floatval($l['prix_unitaire']) * intval($l['quantite']); ?>
                <div class="print-row print-ligne" data-print-line>
                    <span><?php echo htmlspecialchars($l['produit_nom']); ?> <span class="muted">×<?php echo intval($l['quantite']); ?></span></span>
                    <span><?php echo number_format($st, 2, ',', ' '); ?></span>
                </div>
            <?php } ?>

            <hr class="rule" style="margin:10px 0;">

            <div class="print-row print-ligne" data-print-line>
                <span>Articles</span>
                <span><?php echo intval($nbArticles); ?></span>
            </div>
            <div class="print-row print-ligne" data-print-line>
                <span>Remise</span>
                <span><?php echo number_format($vente['remise'], 2, ',', ' '); ?></span>
            </div>

            <div class="ticket-total print-ligne" data-print-line>
                <span class="ticket-total__label">Total TTC</span>
                <span class="ticket-total__valeur"><?php echo number_format($vente['total'], 2, ',', ' '); ?> <small>DH</small></span>
            </div>

            <?php if ($paiement) { ?>
                <div class="print-row print-ligne" data-print-line>
                    <span><?php echo htmlspecialchars($modeLabel); ?></span>
                    <span><?php echo number_format($paiement['montant_recu'], 2, ',', ' '); ?></span>
                </div>
                <div class="print-row print-ligne" data-print-line>
                    <span>Rendu</span>
                    <span><?php echo number_format($paiement['monnaie_rendue'], 2, ',', ' '); ?></span>
                </div>
            <?php } ?>

            <div class="center print-ligne" data-print-line style="margin-top:14px;">
                <span class="tampon tampon--plein">Payé</span>
            </div>

            <div class="center print-ligne" data-print-line style="margin-top:14px;">
                <span class="barcode barcode--fin" aria-hidden="true"></span>
                <p class="tiny mono muted" style="margin-top:5px;"><?php echo str_pad(intval($vente['id']), 4, '0', STR_PAD_LEFT); ?> · <?php echo htmlspecialchars(!empty($lignes[0]['code_barres']) ? $lignes[0]['code_barres'] : 'SELLIO'); ?></p>
            </div>

            <p class="ticket-pied print-ligne" data-print-line>Merci · À bientôt chez Sellio</p>

            <div class="ticket-zigzag print-ligne" data-print-line aria-hidden="true"></div>
        </article>

        <p class="ticket-note no-print">Papier 80 mm · dentelure · conserver 6 mois</p>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var ticket = document.getElementById('ticketFinal');
        var replay = document.getElementById('replayBtn');
        var print = document.getElementById('printBtn');

        function play() {
            if (window.Sellio && ticket) window.Sellio.printTicket(ticket);
        }

        window.setTimeout(play, 260);
        if (replay) replay.addEventListener('click', play);
        if (print) {
            print.addEventListener('click', function () {
                play();
                window.setTimeout(function () { window.print(); }, 260);
            });
        }
    });
</script>
</body>
</html>
