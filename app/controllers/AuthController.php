<?php
/**
 * D03 (Bouyala) : Authentification (inscription, connexion, déconnexion).
 */

class AuthController extends Controller
{
    private UtilisateurModel $userModel;

    public function __construct()
    {
        $this->userModel = new UtilisateurModel();
    }

    public function showLogin(): void
    {
        if (currentUser() !== null) {
            $this->redirect(isAdmin() ? 'admin-dashboard' : 'profil');
        }
        $this->render('auth/login', [
            'pageTitle' => 'Connexion — Maison Sève',
            'old'       => [],
        ]);
    }

    public function login(): void
    {
        $email    = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['mot_de_passe'] ?? '');

        if (!Validator::email($email) || $password === '') {
            setFlash('error', 'Veuillez saisir une adresse e-mail valide et votre mot de passe.');
            $this->render('auth/login', [
                'pageTitle' => 'Connexion — Maison Sève',
                'old'       => ['email' => $email],
            ]);
            return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || empty($user['actif']) || !password_verify($password, $user['mot_de_passe_hash'])) {
            setFlash('error', 'Identifiants incorrects. Vérifiez votre e-mail et votre mot de passe.');
            $this->render('auth/login', [
                'pageTitle' => 'Connexion — Maison Sève',
                'old'       => ['email' => $email],
            ]);
            return;
        }

        // Régénération de l'identifiant de session après connexion (prévention fixation de session)
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'        => (int) $user['id'],
            'nom'       => $user['nom'],
            'prenom'    => $user['prenom'],
            'email'     => $user['email'],
            'telephone' => $user['telephone'],
            'adresse'   => $user['adresse'],
            'role'      => $user['role'],
        ];

        setFlash('success', 'Ravi de vous revoir, ' . $user['prenom'] . ' !');

        if (!empty($_SESSION['redirect_after_login'])) {
            $dest = (string) $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            // Autorise uniquement les redirections internes relatives
            if (str_starts_with($dest, '/') || str_starts_with($dest, 'index.php')) {
                header('Location: ' . $dest);
                exit;
            }
        }

        $this->redirect($user['role'] === 'admin' ? 'admin-dashboard' : 'profil');
    }

    public function showRegister(): void
    {
        if (currentUser() !== null) {
            $this->redirect('profil');
        }
        $this->render('auth/register', [
            'pageTitle' => 'Créer un compte — Maison Sève',
            'old'       => [],
            'errors'    => [],
        ]);
    }

    public function register(): void
    {
        $data = [
            'prenom'                => trim((string) ($_POST['prenom'] ?? '')),
            'nom'                   => trim((string) ($_POST['nom'] ?? '')),
            'email'                 => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
            'telephone'             => trim((string) ($_POST['telephone'] ?? '')),
            'adresse'               => trim((string) ($_POST['adresse'] ?? '')),
            'mot_de_passe'          => (string) ($_POST['mot_de_passe'] ?? ''),
            'mot_de_passe_confirm'  => (string) ($_POST['mot_de_passe_confirm'] ?? ''),
        ];

        $errors = [];
        if (!Validator::required($data['prenom']) || !Validator::maxLength($data['prenom'], 80)) {
            $errors[] = 'Le prénom est obligatoire (80 caractères maximum).';
        }
        if (!Validator::required($data['nom']) || !Validator::maxLength($data['nom'], 80)) {
            $errors[] = 'Le nom est obligatoire (80 caractères maximum).';
        }
        if (!Validator::email($data['email'])) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        } elseif ($this->userModel->emailExists($data['email'])) {
            $errors[] = 'Un compte existe déjà avec cette adresse e-mail.';
        }
        if ($data['telephone'] !== '' && !Validator::phone($data['telephone'])) {
            $errors[] = 'Le numéro de téléphone saisi est invalide.';
        }
        if (!Validator::minLength($data['mot_de_passe'], 8)) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($data['mot_de_passe'] !== $data['mot_de_passe_confirm']) {
            $errors[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if (!empty($errors)) {
            $this->render('auth/register', [
                'pageTitle' => 'Créer un compte — Maison Sève',
                'old'       => $data,
                'errors'    => $errors,
            ]);
            return;
        }

        $userId = $this->userModel->create($data);
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'        => $userId,
            'nom'       => $data['nom'],
            'prenom'    => $data['prenom'],
            'email'     => $data['email'],
            'telephone' => $data['telephone'] ?: null,
            'adresse'   => $data['adresse'] ?: null,
            'role'      => 'client',
        ];

        setFlash('success', 'Bienvenue chez Maison Sève ! Votre compte a bien été créé.');
        $this->redirect('profil');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        session_start();
        setFlash('info', 'Vous avez été déconnecté avec succès.');
        $this->redirect('accueil');
    }
}
