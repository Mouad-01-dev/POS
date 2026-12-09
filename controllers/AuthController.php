<?php
// controllers/AuthController.php
// Connexion / déconnexion / redirection selon le rôle

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function login()
    {
        // Si déjà connecté, rediriger vers l'espace du rôle
        if (Auth::estConnecte() && Auth::verifierExpiration()) {
            $this->redirigerSelonRole(Auth::role());
        }

        $erreur = '';
        $email = '';

        // Traitement du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifierCsrf();

            $email = Validator::nettoyer(isset($_POST['email']) ? $_POST['email'] : '');
            $motDePasse = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

            // Validation simple
            if (!Validator::obligatoire($email) || !Validator::obligatoire($motDePasse)) {
                $erreur = 'Veuillez remplir tous les champs.';
            } elseif (!Validator::email($email)) {
                $erreur = 'Email invalide.';
            } else {
                // Chercher l'utilisateur
                $utilisateur = Utilisateur::trouverParEmail($email);

                if (!$utilisateur) {
                    $erreur = 'Email ou mot de passe incorrect.';
                } elseif ((int)$utilisateur['actif'] !== 1) {
                    $erreur = 'Ce compte est désactivé. Contactez l\'administrateur.';
                } elseif ((int)$utilisateur['tentatives'] >= 5) {
                    $erreur = 'Compte bloqué après 5 tentatives. Contactez l\'administrateur.';
                } elseif (!password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
                    // Mauvais mot de passe : augmenter les tentatives
                    $tentatives = (int)$utilisateur['tentatives'] + 1;
                    Utilisateur::mettreAJourTentatives($utilisateur['id'], $tentatives);

                    if ($tentatives >= 5) {
                        Utilisateur::bloquerCompte($utilisateur['id']);
                        $erreur = 'Compte bloqué après 5 tentatives.';
                    } else {
                        $reste = 5 - $tentatives;
                        $erreur = 'Email ou mot de passe incorrect. Tentatives restantes : ' . $reste;
                    }
                } else {
                    // Connexion réussie
                    Utilisateur::enregistrerConnexion($utilisateur['id']);
                    Auth::connecter($utilisateur);

                    // Journaliser la connexion (simple)
                    $this->journaliser($utilisateur['id'], 'Connexion', 'Connexion réussie');

                    $this->redirigerSelonRole($utilisateur['role']);
                }
            }
        }

        $this->render('auth/login', array(
            'erreur' => $erreur,
            'email' => $email
        ));
    }

    // Déconnexion
    public function logout()
    {
        if (Auth::estConnecte()) {
            $id = Auth::id();
            $this->journaliser($id, 'Déconnexion', 'Déconnexion de l\'utilisateur');
        }

        Auth::deconnecter();
        header('Location: ' . BASE_URL . 'index.php?ctrl=auth&action=login');
        exit;
    }

    // Redirection selon le rôle
    private function redirigerSelonRole($role)
    {
        switch ($role) {
            case 'admin':
                header('Location: ' . BASE_URL . 'index.php?role=admin&ctrl=dashboard&action=index');
                exit;
            case 'stock':
                header('Location: ' . BASE_URL . 'index.php?role=stock&ctrl=produit&action=index');
                exit;
            case 'caissier':
                header('Location: ' . BASE_URL . 'index.php?role=caissier&ctrl=vente&action=index');
                exit;
            case 'client':
                header('Location: ' . BASE_URL . 'index.php?role=client&ctrl=catalogue&action=index');
                exit;
            default:
                header('Location: ' . BASE_URL . 'index.php?ctrl=auth&action=login');
                exit;
        }
    }

    // Enregistrer une action dans le journal (simple)
    private function journaliser($utilisateurId, $action, $details)
    {
        $conn = Database::getConnexion();
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
        $sql = "INSERT INTO journal (utilisateur_id, action, details, ip, date_action) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('isss', $utilisateurId, $action, $details, $ip);
            $stmt->execute();
            $stmt->close();
        }
    }
}
