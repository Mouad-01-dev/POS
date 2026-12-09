<?php
// index.php - Contrôleur frontal
// Toutes les requêtes passent par ici

// Chemin de base du projet
define('BASE_PATH', __DIR__ . '/');

// Charger la configuration
require_once BASE_PATH . 'config/config.php';

// Charger les classes du noyau (core)
require_once BASE_PATH . 'core/Database.php';
require_once BASE_PATH . 'core/Auth.php';
require_once BASE_PATH . 'core/Csrf.php';
require_once BASE_PATH . 'core/Validator.php';
require_once BASE_PATH . 'core/Controller.php';
require_once BASE_PATH . 'core/Router.php';

// Charger le modèle de base Utilisateur (utile pour l'auth)
require_once BASE_PATH . 'models/Utilisateur.php';

// Lancer le routeur
$router = new Router();
$router->dispatch();
