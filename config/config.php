<?php
// Configuration de base de Sellio (XAMPP / Laragon)
// Modifiez ces valeurs selon votre environnement local.

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sellio');

// URL de base du projet (adapter si nécessaire)
define('BASE_URL', '/sellio/');

// Nom de l'application
define('APP_NAME', 'Sellio');

// Durée de session en minutes
define('SESSION_DUREE_MINUTES', 30);

// Affichage des erreurs (à mettre à false en production)
define('APP_DEBUG', true);

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// Fuseau horaire
date_default_timezone_set('Africa/Casablanca');
