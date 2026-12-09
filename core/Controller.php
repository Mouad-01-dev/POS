<?php
// core/Controller.php
// Contrôleur de base

class Controller
{
    // Afficher une vue
    protected function render($vue, $donnees = array())
    {
        // Extraire les variables pour la vue
        extract($donnees);

        // Récupérer un éventuel message flash
        $flash = $this->getFlash();

        $fichierVue = BASE_PATH . 'views/' . $vue . '.php';

        if (!file_exists($fichierVue)) {
            die('Vue introuvable : ' . htmlspecialchars($vue));
        }

        require $fichierVue;
    }

    // Redirection
    protected function rediriger($url)
    {
        // Si l'URL commence par http, on redirige directement
        if (strpos($url, 'http') === 0) {
            header('Location: ' . $url);
            exit;
        }
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    // Vérifier le rôle
    protected function exigerRole($roles)
    {
        Auth::exigerRole($roles);
    }

    // Enregistrer un message flash
    protected function messageFlash($type, $texte)
    {
        Auth::demarrerSession();
        $_SESSION['flash'] = array(
            'type' => $type,
            'texte' => $texte
        );
    }

    // Lire et supprimer le message flash
    protected function getFlash()
    {
        Auth::demarrerSession();
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    // Vérifier le CSRF pour les formulaires POST
    protected function verifierCsrf()
    {
        $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::verifier($token)) {
            die('Jeton CSRF invalide.');
        }
    }
}
