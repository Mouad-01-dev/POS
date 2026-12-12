<?php
// includes/header_client.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$headerRole = 'client';
require_once __DIR__ . '/navigation.php';
require_once __DIR__ . '/icons.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio — Espace Client</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="../../assets/js/tailwind.config.js"></script>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="../../assets/js/ui.js" defer></script>
</head>
<body class="client-body">
<a class="skip-link" href="#contenu">Aller au contenu</a>

<div class="client-shell">
    <header class="client-bar">
        <div class="client-marque">
            <img class="logo-img" src="../../images/Sellio%20-%20Copy%20-%20Copy.png" alt="Sellio">
            <span class="espace">Espace client</span>
        </div>

        <div class="client-bar-droite">
            <span class="clock hide-sm" data-clock aria-label="Heure">--:--:--</span>
            <div class="topbar-user">
                <span class="avatar" aria-hidden="true"><?php echo htmlspecialchars($sellioInitials); ?></span>
                <span class="topbar-user-nom"><?php echo htmlspecialchars($userNom); ?></span>
            </div>
            <a class="bouton bouton--sm" href="../../controllers/logout.php">Quitter</a>
        </div>
    </header>

    <nav class="client-nav" aria-label="Navigation client">
        <?php foreach ($navGroups as $groupItems) {
            foreach ($groupItems as $item) {
                $isActive = in_array($currentFile, $item['match']);
        ?>
            <a href="<?php echo htmlspecialchars($item['url']); ?>"<?php echo $isActive ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo htmlspecialchars($item['label']); ?></a>
        <?php }
        } ?>
    </nav>

    <main class="client-page" id="contenu">
