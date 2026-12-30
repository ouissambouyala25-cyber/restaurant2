<?php
/**
 * D16 (Bouyala) : Gestion du profil client (informations, mot de passe, historique).
 */

class ProfilController extends Controller
{
    private UtilisateurModel $userModel;
    private ReservationModel $reservationModel;
    private CommandeModel $commandeModel;

    public function __construct()
    {
        $this->userModel        = new UtilisateurModel();
        $this->reservationModel = new ReservationModel();
        $this->commandeModel    = new CommandeModel();
    }

    public function index(): void
    {
        $sessionUser = $this->requireAuth();
        $user = $this->userModel->findById((int) $sessionUser['id']) ?? $sessionUser;

        $reservations = $this->reservationModel->getByUser((int) $user['id'], $user['email']);
        $commandes    = $this->commandeModel->getByUser((int) $user['id'], $user['email']);

        $this->render('profil/index', [
            'pageTitle'    => 'Mon Profil — Maison Sève',
            'user'         => $user,
            'reservations' => $reservations,
            'commandes'    => $commandes,
            'extraCss'     => ['assets/css/panier.css'],
        ]);
    }

    public function editForm(): void
    {
        $sessionUser = $this->requireAuth();
        $user = $this->userModel->findById((int) $sessionUser['id']) ?? $sessionUser;

        $this->render('profil/edit', [
            'pageTitle' => 'Modifier mon profil — Maison Sève',
            'user'      => $user,
            'errors'    => [],
        ]);
    }

    public function update(): void
    {
        $sessionUser = $this->requireAuth();
        $userId = (int) $sessionUser['id'];

        $data = [
            'prenom'    => trim((string) ($_POST['prenom'] ?? '')),
            'nom'       => trim((string) ($_POST['nom'] ?? '')),
            'email'     => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
            'telephone' => trim((string) ($_POST['telephone'] ?? '')),
            'adresse'   => trim((string) ($_POST['adresse'] ?? '')),
        ];

        $errors = [];
        if (!Validator::required($data['prenom']) || !Validator::maxLength($data['prenom'], 80)) {
            $errors[] = 'Le prénom est obligatoire.';
        }
        if (!Validator::required($data['nom']) || !Validator::maxLength($data['nom'], 80)) {
            $errors[] = 'Le nom est obligatoire.';
        }
        if (!Validator::email($data['email'])) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        } elseif ($this->userModel->emailExists($data['email'], $userId)) {
            $errors[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
        }
        if ($data['telephone'] !== '' && !Validator::phone($data['telephone'])) {
            $errors[] = 'Le numéro de téléphone est invalide.';
        }

        if (!empty($errors)) {
            $data['id'] = $userId;
            $this->render('profil/edit', [
                'pageTitle' => 'Modifier mon profil — Maison Sève',
                'user'      => $data,
                'errors'    => $errors,
            ]);
            return;
        }

        $this->userModel->updateProfile($userId, $data);
        $_SESSION['user']['prenom']    = $data['prenom'];
        $_SESSION['user']['nom']       = $data['nom'];
        $_SESSION['user']['email']     = $data['email'];
        $_SESSION['user']['telephone'] = $data['telephone'] ?: null;
        $_SESSION['user']['adresse']   = $data['adresse'] ?: null;

        setFlash('success', 'Vos informations personnelles ont été enregistrées.');
        $this->redirect('profil');
    }

    public function updatePassword(): void
    {
        $sessionUser = $this->requireAuth();
        $userId = (int) $sessionUser['id'];

        $actuel  = (string) ($_POST['mot_de_passe_actuel'] ?? '');
        $nouveau = (string) ($_POST['nouveau_mot_de_passe'] ?? '');
        $confirm = (string) ($_POST['confirm_mot_de_passe'] ?? '');

        if (!$this->userModel->verifyPassword($userId, $actuel)) {
            setFlash('error', 'Le mot de passe actuel est incorrect.');
            $this->redirect('profil-edit');
        }
        if (!Validator::minLength($nouveau, 8)) {
            setFlash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
            $this->redirect('profil-edit');
        }
        if ($nouveau !== $confirm) {
            setFlash('error', 'La confirmation du nouveau mot de passe ne correspond pas.');
            $this->redirect('profil-edit');
        }

        $this->userModel->updatePassword($userId, $nouveau);
        setFlash('success', 'Votre mot de passe a été modifié avec succès.');
        $this->redirect('profil');
    }
}
