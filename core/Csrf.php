<?php
// core/Csrf.php
// Jeton CSRF simple (cours)

class Csrf
{
    // Générer ou récupérer le jeton
    public static function generer()
    {
        Auth::demarrerSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Champ hidden à mettre dans les formulaires
    public static function champ()
    {
        $token = self::generer();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }

    // Vérifier le jeton reçu
    public static function verifier($token)
    {
        Auth::demarrerSession();
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        if (!is_string($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}
