<?php
// core/Router.php
// Routeur simple : lit role, ctrl, action dans l'URL

class Router
{
    public function dispatch()
    {
        // Valeurs par défaut
        $role = isset($_GET['role']) ? $_GET['role'] : '';
        $ctrl = isset($_GET['ctrl']) ? $_GET['ctrl'] : 'auth';
        $action = isset($_GET['action']) ? $_GET['action'] : 'login';

        // Nettoyage simple (sécurité basique)
        $role = preg_replace('/[^a-z]/', '', strtolower($role));
        $ctrl = preg_replace('/[^a-zA-Z]/', '', $ctrl);
        $action = preg_replace('/[^a-zA-Z0-9_]/', '', $action);

        // Cas spécial : authentification
        if ($ctrl === 'auth' || $ctrl === '') {
            $controllerName = 'AuthController';
            $fichier = __DIR__ . '/../controllers/AuthController.php';
        } else {
            // Contrôleur dans un dossier de rôle
            $controllerName = ucfirst($ctrl) . 'Controller';
            $fichier = __DIR__ . '/../controllers/' . $role . '/' . $controllerName . '.php';
        }

        // Vérifier le fichier contrôleur
        if (!file_exists($fichier)) {
            http_response_code(404);
            die('Contrôleur introuvable.');
        }

        require_once $fichier;

        // Vérifier la classe
        if (!class_exists($controllerName)) {
            http_response_code(404);
            die('Classe contrôleur introuvable.');
        }

        $controller = new $controllerName();

        // Vérifier la méthode (action)
        if (!method_exists($controller, $action)) {
            http_response_code(404);
            die('Action introuvable.');
        }

        // Appeler l'action
        $controller->$action();
    }
}
