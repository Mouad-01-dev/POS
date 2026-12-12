<?php
// includes/header_caissier.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$headerRole = 'caissier';
require_once __DIR__ . '/navigation.php';
require_once __DIR__ . '/icons.php';
$isVenteScreen = ($currentFile === 'vente.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio — Caisse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="../../assets/js/tailwind.config.js"></script>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="../../assets/js/ui.js" defer></script>
</head>
<body class="counter-body">
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="counter-topbar">
    <div class="counter-marque">
        <span class="logo-chip">
            <img class="logo-img" src="../../images/Sellio%20-%20Copy%20-%20Copy.png" alt="Sellio">
        </span>
        <span class="counter-sep" aria-hidden="true"></span>
        <span class="counter-poste">Caisse <b>01</b> · Comptoir</span>
    </div>

    <div class="counter-droite">
        <span class="statut-live"><span class="point-live"></span> <?php echo htmlspecialchars($navActiveLabel); ?></span>
        <span class="clock" id="horloge" aria-label="Heure">--:--:--</span>
        <span class="counter-caissier">
            <span class="avatar" aria-hidden="true"><?php echo htmlspecialchars($sellioInitials); ?></span>
            <span><?php echo htmlspecialchars($userNom); ?></span>
        </span>
        <a class="counter-quitter" href="../../controllers/logout.php">Quitter <span aria-hidden="true">×</span></a>
    </div>
</header>

<nav class="counter-nav" aria-label="Navigation caisse">
    <?php foreach ($navGroups as $groupItems) {
        foreach ($groupItems as $item) {
            $isActive = in_array($currentFile, $item['match']);
    ?>
        <a href="<?php echo htmlspecialchars($item['url']); ?>"<?php echo $isActive ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo htmlspecialchars($item['label']); ?></a>
    <?php }
    } ?>
</nav>

<?php if ($isVenteScreen) { ?>
<main class="counter-page" id="contenu">
<?php } else { ?>
<main class="page" id="contenu">
<?php } ?>
