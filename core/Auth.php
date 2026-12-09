<?php
// core/Auth.php
// Gestion de la session et des rôles

class Auth
{
    // Démarre la session si nécessaire
    public static function demarrerSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Connecter l'utilisateur en session
    public static function connecter($utilisateur)
    {
        self::demarrerSession();
        session_regenerate_id(true); // sécurité : évite la fixation de session

        $_SESSION['user_id'] = $utilisateur['id'];
        $_SESSION['user_nom'] = $utilisateur['nom'];
        $_SESSION['user_email'] = $utilisateur['email'];
        $_SESSION['user_role'] = $utilisateur['role'];
        $_SESSION['derniere_activite'] = time();
    }

    // Déconnecter
    public static function deconnecter()
    {
        self::demarrerSession();
        $_SESSION = array();
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    // Vérifier si connecté
    public static function estConnecte()
    {
        self::demarrerSession();
        return isset($_SESSION['user_id']);
    }

    // Récupérer l'id utilisateur
    public static function id()
    {
        self::demarrerSession();
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }

    // Récupérer le rôle
    public static function role()
    {
        self::demarrerSession();
        return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
    }

    // Récupérer le nom
    public static function nom()
    {
        self::demarrerSession();
        return isset($_SESSION['user_nom']) ? $_SESSION['user_nom'] : '';
    }

    // Vérifier expiration de session (30 minutes)
    public static function verifierExpiration()
    {
        self::demarrerSession();

        if (!self::estConnecte()) {
            return false;
        }

        $duree = defined('SESSION_DUREE_MINUTES') ? SESSION_DUREE_MINUTES : 30;
        $limite = $duree * 60;

        if (isset($_SESSION['derniere_activite']) && (time() - $_SESSION['derniere_activite'] > $limite)) {
            self::deconnecter();
            return false;
        }

        // Mettre à jour l'activité
        $_SESSION['derniere_activite'] = time();
        return true;
    }

    // Exiger un rôle précis (ou tableau de rôles)
    public static function exigerRole($roles)
    {
        self::demarrerSession();

        if (!self::verifierExpiration()) {
            header('Location: index.php?ctrl=auth&action=login');
            exit;
        }

        if (is_string($roles)) {
            $roles = array($roles);
        }

        $roleUtilisateur = self::role();
        if (!in_array($roleUtilisateur, $roles)) {
            http_response_code(403);
            die('Accès refusé.');
        }
    }
}
