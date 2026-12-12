<?php
// includes/navigation.php - configuration du menu latéral selon le rôle
// $headerRole doit être défini avant l'inclusion (admin, stock, caissier, client)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($headerRole)) {
    $headerRole = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'admin';
}

$currentFile = basename($_SERVER['SCRIPT_NAME'] ?? '');

$sellioRoles = array(
    'admin'    => array('label' => 'Administrateur', 'espace' => 'Admin', 'subtitle' => "Pilotage de l'activité Sellio"),
    'stock'    => array('label' => 'Gestionnaire de stock', 'espace' => 'Stock', 'subtitle' => 'Produits, fournisseurs et mouvements'),
    'caissier' => array('label' => 'Caissier', 'espace' => 'Caisse', 'subtitle' => 'Point de vente et encaissement'),
    'client'   => array('label' => 'Client', 'espace' => 'Client', 'subtitle' => 'Votre espace fidélité'),
);

$sellioNav = array(
    'admin' => array(
        'Pilotage' => array(
            array('label' => 'Tableau de bord', 'icon' => 'dashboard', 'url' => '../../controllers/admin/dashboard.php', 'match' => array('dashboard.php')),
        ),
        'Gestion' => array(
            array('label' => 'Utilisateurs', 'icon' => 'users', 'url' => '../../controllers/admin/utilisateur_read.php', 'match' => array('utilisateur_read.php', 'utilisateur_create.php', 'utilisateur_update.php')),
            array('label' => 'Catégories', 'icon' => 'tags', 'url' => '../../controllers/admin/categorie_read.php', 'match' => array('categorie_read.php', 'categorie_create.php', 'categorie_update.php')),
            array('label' => 'Ventes', 'icon' => 'receipt', 'url' => '../../controllers/admin/vente_read.php', 'match' => array('vente_read.php', 'vente_detail.php')),
            array('label' => 'Statistiques', 'icon' => 'chart', 'url' => '../../controllers/admin/statistique_read.php', 'match' => array('statistique_read.php')),
        ),
        'Système' => array(
            array('label' => 'Journal', 'icon' => 'history', 'url' => '../../controllers/admin/journal_read.php', 'match' => array('journal_read.php')),
            array('label' => 'Paramètres', 'icon' => 'settings', 'url' => '../../controllers/admin/parametre_update.php', 'match' => array('parametre_update.php')),
            array('label' => 'Export CSV', 'icon' => 'download', 'url' => '../../controllers/admin/export_ventes.php', 'match' => array('export_ventes.php')),
            array('label' => 'Sauvegarde', 'icon' => 'database', 'url' => '../../controllers/admin/sauvegarde.php', 'match' => array('sauvegarde.php')),
        ),
    ),
    'stock' => array(
        'Stock' => array(
            array('label' => 'Produits', 'icon' => 'package', 'url' => '../../controllers/stock/produit_read.php', 'match' => array('produit_read.php', 'produit_create.php', 'produit_update.php', 'produit_import.php')),
            array('label' => 'Fournisseurs', 'icon' => 'truck', 'url' => '../../controllers/stock/fournisseur_read.php', 'match' => array('fournisseur_read.php', 'fournisseur_create.php', 'fournisseur_update.php')),
            array('label' => 'Approvisionnements', 'icon' => 'cart', 'url' => '../../controllers/stock/approvisionnement_read.php', 'match' => array('approvisionnement_read.php', 'approvisionnement_create.php')),
            array('label' => 'Mouvements', 'icon' => 'arrows', 'url' => '../../controllers/stock/mouvement_read.php', 'match' => array('mouvement_read.php')),
        ),
        'Contrôle' => array(
            array('label' => 'Inventaire', 'icon' => 'clipboard', 'url' => '../../controllers/stock/inventaire_read.php', 'match' => array('inventaire_read.php', 'inventaire_create.php')),
            array('label' => 'Étiquettes', 'icon' => 'tag', 'url' => '../../controllers/stock/etiquette_read.php', 'match' => array('etiquette_read.php')),
            array('label' => 'Alertes', 'icon' => 'alert', 'url' => '../../controllers/stock/alerte_read.php', 'match' => array('alerte_read.php')),
        ),
    ),
    'caissier' => array(
        'Caisse' => array(
            array('label' => 'Nouvelle vente', 'icon' => 'cart', 'url' => '../../controllers/caissier/vente.php', 'match' => array('vente.php')),
            array('label' => 'Ouvrir la caisse', 'icon' => 'unlock', 'url' => '../../controllers/caissier/caisse_ouvrir.php', 'match' => array('caisse_ouvrir.php')),
            array('label' => 'Fermer la caisse', 'icon' => 'lock', 'url' => '../../controllers/caissier/caisse_fermer.php', 'match' => array('caisse_fermer.php')),
        ),
        'Suivi' => array(
            array('label' => 'Retours', 'icon' => 'rotate', 'url' => '../../controllers/caissier/retour_read.php', 'match' => array('retour_read.php', 'retour_create.php')),
            array('label' => 'Historique', 'icon' => 'clock', 'url' => '../../controllers/caissier/historique_read.php', 'match' => array('historique_read.php', 'ticket.php')),
        ),
    ),
    'client' => array(
        'Boutique' => array(
            array('label' => 'Catalogue', 'icon' => 'grid', 'url' => '../../controllers/client/catalogue_read.php', 'match' => array('catalogue_read.php', 'produit_detail.php')),
            array('label' => 'Promotions', 'icon' => 'percent', 'url' => '../../controllers/client/promotion_read.php', 'match' => array('promotion_read.php')),
            array('label' => 'Mes favoris', 'icon' => 'heart', 'url' => '../../controllers/client/favori_read.php', 'match' => array('favori_read.php', 'favori_delete.php')),
        ),
        'Mon compte' => array(
            array('label' => 'Mes achats', 'icon' => 'bag', 'url' => '../../controllers/client/achat_read.php', 'match' => array('achat_read.php', 'ticket.php')),
            array('label' => 'Ma fidélité', 'icon' => 'award', 'url' => '../../controllers/client/fidelite_read.php', 'match' => array('fidelite_read.php')),
            array('label' => 'Réclamations', 'icon' => 'message', 'url' => '../../controllers/client/reclamation_read.php', 'match' => array('reclamation_read.php', 'reclamation_create.php')),
            array('label' => 'Mon profil', 'icon' => 'user', 'url' => '../../controllers/client/profil_update.php', 'match' => array('profil_update.php')),
        ),
    ),
);

$navGroups = isset($sellioNav[$headerRole]) ? $sellioNav[$headerRole] : array();
$roleInfo = isset($sellioRoles[$headerRole]) ? $sellioRoles[$headerRole] : array('label' => 'Utilisateur', 'espace' => 'Espace', 'subtitle' => '');

$navActiveLabel = '';
foreach ($navGroups as $sellioGroup) {
    foreach ($sellioGroup as $sellioItem) {
        if (in_array($currentFile, $sellioItem['match'])) {
            $navActiveLabel = $sellioItem['label'];
        }
    }
}
if ($navActiveLabel === '') {
    $navActiveLabel = $roleInfo['label'];
}

$roleHome = '../../index.php';
foreach ($navGroups as $groupItems) {
    if (!empty($groupItems)) {
        $roleHome = $groupItems[0]['url'];
        break;
    }
}

$userNom = isset($_SESSION['user_nom']) ? $_SESSION['user_nom'] : 'Utilisateur';

// Initiales pour l'avatar
$sellioParts = preg_split('/\s+/', trim($userNom));
$sellioInitials = '';
if (!empty($sellioParts[0])) {
    $sellioInitials .= function_exists('mb_substr') ? mb_substr($sellioParts[0], 0, 1, 'UTF-8') : substr($sellioParts[0], 0, 1);
}
if (count($sellioParts) > 1) {
    $lastPart = end($sellioParts);
    $sellioInitials .= function_exists('mb_substr') ? mb_substr($lastPart, 0, 1, 'UTF-8') : substr($lastPart, 0, 1);
}
$sellioInitials = function_exists('mb_strtoupper') ? mb_strtoupper($sellioInitials, 'UTF-8') : strtoupper($sellioInitials);
?>
