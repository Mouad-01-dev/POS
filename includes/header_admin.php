<?php
// includes/header_admin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$headerRole = 'admin';
require_once __DIR__ . '/navigation.php';
require_once __DIR__ . '/icons.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="../../assets/js/tailwind.config.js"></script>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="../../assets/js/ui.js" defer></script>
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<div class="shell">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="shell-main">
        <header class="topbar">
            <div class="topbar-gauche">
                <button class="icone-btn mobile-menu-btn" id="sidebarToggle" type="button"
                        aria-label="Ouvrir le menu" aria-controls="appSidebar" aria-expanded="false">≡</button>
                <div class="topbar-titre">
                    <h1><?php echo htmlspecialchars($navActiveLabel); ?></h1>
                    <p><?php echo htmlspecialchars($roleInfo['subtitle']); ?></p>
                </div>
            </div>

            <div class="topbar-droite">
                <span class="topbar-date"><span data-date><?php echo date('d/m/Y'); ?></span></span>
                <span class="clock" data-clock aria-label="Heure">--:--:--</span>
                <div class="topbar-user">
                    <span class="avatar" aria-hidden="true"><?php echo htmlspecialchars($sellioInitials); ?></span>
                    <span class="topbar-user-nom"><?php echo htmlspecialchars($userNom); ?></span>
                </div>
                <a class="bouton bouton--sm hide-sm" href="../../controllers/logout.php">Quitter</a>
            </div>
        </header>

        <main class="page" id="contenu">
