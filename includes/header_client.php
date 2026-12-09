<?php
// includes/header_client.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellio - Espace Client</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>tailwind.config = { darkMode:'class', theme:{ extend:{ colors:{ primary:'#2563EB', dark:'#0F172A', light:'#F1F5F9' }}}}</script>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="bg-light min-h-screen" style="background-color:#F1F5F9;">
<div class="flex min-h-screen">
    <aside class="w-64 text-white p-4 hidden md:block" style="background-color:#0F172A;">
        <h2 class="text-2xl font-bold mb-6">Sellio <span class="text-sm font-normal">Client</span></h2>
        <p class="text-sm mb-6 text-gray-300">Bonjour, <?php echo htmlspecialchars($_SESSION['user_nom']); ?></p>
        <nav class="space-y-2 text-sm">
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/catalogue_read.php">Catalogue</a>
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/achat_read.php">Mes achats</a>
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/fidelite_read.php">Ma fidélité</a>
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/promotion_read.php">Promotions</a>
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/favori_read.php">Favoris</a>
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/reclamation_read.php">Réclamations</a>
            <a class="block px-3 py-2 rounded hover:bg-blue-600" href="../../controllers/client/profil_update.php">Profil</a>
            <a class="block px-3 py-2 rounded mt-6" style="background-color:#2563EB;" href="../../controllers/logout.php">Déconnexion</a>
        </nav>
    </aside>
    <main class="flex-1">
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <button id="btnDarkMode" class="text-sm px-3 py-1 rounded border">Mode sombre</button>
            <div class="md:hidden"><a href="../../controllers/logout.php" style="color:#2563EB;">Déconnexion</a></div>
        </header>
        <div class="p-6">
