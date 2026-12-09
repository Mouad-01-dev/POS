<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket #<?php echo intval($vente['id']); ?></title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:20px; }
    .ticket { max-width: 380px; margin:0 auto; background:white; padding:20px; border:1px solid #ddd; }
    h1 { text-align:center; margin:0; font-size:24px; color:#2563EB; }
    .center { text-align:center; }
    .muted { color:#666; font-size:12px; }
    table { width:100%; border-collapse:collapse; font-size:13px; margin-top:10px; }
    th,td { padding:4px 0; border-bottom:1px dashed #ddd; }
    .right { text-align:right; }
    .total { font-size:16px; font-weight:bold; }
    .actions { text-align:center; margin-top:15px; }
    .btn { background:#2563EB; color:white; border:none; padding:8px 14px; border-radius:4px; cursor:pointer; text-decoration:none; }
    @media print { .actions { display:none; } body { background:white; padding:0; } .ticket { border:none; } }
  </style>
</head>
<body>
  <div class="ticket">
    <h1>Sellio</h1>
    <p class="center muted">Ticket de vente #<?php echo intval($vente['id']); ?></p>
    <p class="muted">Date : <?php echo htmlspecialchars($vente['date_vente']); ?><br>
    Caissier : <?php echo htmlspecialchars($vente['caissier_nom']); ?><br>
    Client : <?php echo htmlspecialchars($vente['client_nom'] ? $vente['client_nom'] : 'Vente comptoir'); ?></p>

    <table>
      <thead><tr><th>Article</th><th>Qt?</th><th class="right">PU</th><th class="right">Total</th></tr></thead>
      <tbody>
        <?php foreach ($lignes as $l) { $st = floatval($l['prix_unitaire']) * intval($l['quantite']); ?>
        <tr>
          <td><?php echo htmlspecialchars($l['produit_nom']); ?></td>
          <td><?php echo intval($l['quantite']); ?></td>
          <td class="right"><?php echo number_format($l['prix_unitaire'],2,',',' '); ?></td>
          <td class="right"><?php echo number_format($st,2,',',' '); ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

    <table style="margin-top:10px;">
      <tr><td>Remise</td><td class="right"><?php echo number_format($vente['remise'],2,',',' '); ?> DH</td></tr>
      <tr class="total"><td>TOTAL</td><td class="right"><?php echo number_format($vente['total'],2,',',' '); ?> DH</td></tr>
      <?php if ($paiement) { ?>
      <tr><td>Mode</td><td class="right"><?php echo htmlspecialchars($paiement['mode']); ?></td></tr>
      <tr><td>Re?u</td><td class="right"><?php echo number_format($paiement['montant_recu'],2,',',' '); ?> DH</td></tr>
      <tr><td>Monnaie</td><td class="right"><?php echo number_format($paiement['monnaie_rendue'],2,',',' '); ?> DH</td></tr>
      <?php } ?>
    </table>

    <p class="center muted" style="margin-top:16px;">Merci de votre visite !<br>Sellio - POS</p>
  </div>
  <div class="actions">
    <button class="btn" onclick="window.print()">Imprimer</button>
    <a class="btn" href="../../controllers/caissier/vente.php" style="background:#0F172A;">Nouvelle vente</a>
  </div>
</body>
</html>
