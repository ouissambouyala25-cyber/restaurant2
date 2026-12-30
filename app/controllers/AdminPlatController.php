<?php
/**
 * D05 (Benchinech) : Administration CRUD des plats et des catégories du menu.
 */

class AdminPlatController extends Controller
{
    private PlatModel $platModel;
    private CategorieModel $catModel;

    public function __construct()
    {
        $this->platModel = new PlatModel();
        $this->catModel  = new CategorieModel();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $catFilter = isset($_GET['categorie_id']) ? (int) $_GET['categorie_id'] : 0;
        $recherche = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

        $this->render('admin/plats/index', [
            'pageTitle'  => 'Gestion du menu & des plats — Administration',
            'plats'      => $this->platModel->getAllAdmin($catFilter > 0 ? $catFilter : null, $recherche),
            'categories' => $this->catModel->getAll(false),
            'catFilter'  => $catFilter,
            'recherche'  => $recherche,
            'extraCss'   => ['assets/css/admin.css', 'assets/css/menu.css'],
        ]);
    }

    public function createForm(): void
    {
        $this->requireAdmin();
        $this->render('admin/plats/form', [
            'pageTitle'  => 'Ajouter un plat — Administration',
            'plat'       => [
                'id' => 0, 'categorie_id' => 0, 'nom' => '', 'description_courte' => '',
                'description' => '', 'prix' => '', 'image' => '', 'allergenes' => '',
                'est_signature' => 0, 'disponible' => 1,
            ],
            'categories' => $this->catModel->getAll(false),
            'errors'     => [],
            'isEdit'     => false,
            'extraCss'   => ['assets/css/admin.css'],
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        [$data, $errors] = $this->validatePlat($_POST, $_FILES['image_file'] ?? null);

        if (!empty($errors)) {
            $this->render('admin/plats/form', [
                'pageTitle'  => 'Ajouter un plat — Administration',
                'plat'       => $data,
                'categories' => $this->catModel->getAll(false),
                'errors'     => $errors,
                'isEdit'     => false,
                'extraCss'   => ['assets/css/admin.css'],
            ]);
            return;
        }

        $this->platModel->create($data);
        setFlash('success', 'Le plat « ' . $data['nom'] . ' » a été ajouté à la carte.');
        $this->redirect('admin-plats');
    }

    public function editForm(): void
    {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $plat = $id > 0 ? $this->platModel->findById($id, false) : null;
        if (!$plat) {
            setFlash('error', 'Plat introuvable.');
            $this->redirect('admin-plats');
        }

        $this->render('admin/plats/form', [
            'pageTitle'  => 'Modifier un plat — Administration',
            'plat'       => $plat,
            'categories' => $this->catModel->getAll(false),
            'errors'     => [],
            'isEdit'     => true,
            'extraCss'   => ['assets/css/admin.css'],
        ]);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $existing = $id > 0 ? $this->platModel->findById($id, false) : null;
        if (!$existing) {
            setFlash('error', 'Plat introuvable.');
            $this->redirect('admin-plats');
        }

        [$data, $errors] = $this->validatePlat($_POST, $_FILES['image_file'] ?? null, $existing['image']);
        $data['id'] = $id;

        if (!empty($errors)) {
            $this->render('admin/plats/form', [
                'pageTitle'  => 'Modifier un plat — Administration',
                'plat'       => $data,
                'categories' => $this->catModel->getAll(false),
                'errors'     => $errors,
                'isEdit'     => true,
                'extraCss'   => ['assets/css/admin.css'],
            ]);
            return;
        }

        $this->platModel->update($id, $data);
        setFlash('success', 'Le plat « ' . $data['nom'] . ' » a été mis à jour.');
        $this->redirect('admin-plats');
    }

    public function toggle(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            $this->platModel->toggleDisponible($id);
            setFlash('success', 'La disponibilité du plat a été modifiée.');
        }
        $this->redirect('admin-plats');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && $this->platModel->delete($id)) {
            setFlash('success', 'Le plat a été supprimé.');
        } else {
            setFlash('error', 'Impossible de supprimer ce plat.');
        }
        $this->redirect('admin-plats');
    }

    public function storeCategorie(): void
    {
        $this->requireAdmin();
        $nom   = trim((string) ($_POST['nom'] ?? ''));
        $desc  = trim((string) ($_POST['description'] ?? ''));
        $ordre = (int) ($_POST['ordre'] ?? 0);
        $active = !empty($_POST['active']) ? 1 : 0;

        if (!Validator::required($nom) || !Validator::maxLength($nom, 80)) {
            setFlash('error', 'Le nom de la catégorie est obligatoire.');
            $this->redirect('admin-plats');
        }

        $this->catModel->create([
            'nom' => $nom, 'description' => $desc, 'ordre' => $ordre, 'active' => $active,
        ]);
        setFlash('success', 'La catégorie « ' . $nom . ' » a été créée.');
        $this->redirect('admin-plats');
    }

    public function deleteCategorie(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && $this->catModel->delete($id)) {
            setFlash('success', 'La catégorie a été supprimée.');
        } else {
            setFlash('error', 'Impossible de supprimer une catégorie qui contient encore des plats.');
        }
        $this->redirect('admin-plats');
    }

    /**
     * Valide les données du formulaire plat et gère l'upload sécurisé d'image.
     *
     * @param array<string, mixed> $input
     * @param array<string, mixed>|null $file
     * @return array{0: array<string, mixed>, 1: array<int, string>}
     */
    private function validatePlat(array $input, ?array $file, ?string $currentImage = null): array
    {
        $data = [
            'categorie_id'       => (int) ($input['categorie_id'] ?? 0),
            'nom'                => trim((string) ($input['nom'] ?? '')),
            'description_courte' => trim((string) ($input['description_courte'] ?? '')),
            'description'        => trim((string) ($input['description'] ?? '')),
            'prix'               => trim((string) ($input['prix'] ?? '')),
            'allergenes'         => trim((string) ($input['allergenes'] ?? '')),
            'est_signature'      => !empty($input['est_signature']) ? 1 : 0,
            'disponible'         => !empty($input['disponible']) ? 1 : 0,
            'image'              => $currentImage ?? '',
        ];

        $errors = [];
        if ($data['categorie_id'] <= 0 || !$this->catModel->findById($data['categorie_id'])) {
            $errors[] = 'Veuillez sélectionner une catégorie valide.';
        }
        if (!Validator::required($data['nom']) || !Validator::maxLength($data['nom'], 120)) {
            $errors[] = 'Le nom du plat est obligatoire (120 caractères max).';
        }
        if (!Validator::required($data['description_courte']) || !Validator::maxLength($data['description_courte'], 220)) {
            $errors[] = 'La description courte est obligatoire (220 caractères max).';
        }
        if (!Validator::required($data['description'])) {
            $errors[] = 'La description complète est obligatoire.';
        }
        if (!Validator::price($data['prix'])) {
            $errors[] = 'Veuillez saisir un prix valide (ex : 18.50).';
        }

        // Chemin image existant dans assets/images/ (sécurisé : interdit tout chemin parent ../)
        $imagePreset = trim((string) ($input['image_path'] ?? ''));
        if ($imagePreset !== '' && preg_match('#^assets/images/[a-zA-Z0-9_\-/]+\.(jpg|jpeg|png|webp)$#', $imagePreset)) {
            $data['image'] = $imagePreset;
        }

        // Upload d'une nouvelle image (optionnel)
        if ($file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $check = Validator::imageUpload($file);
            if (!$check['ok']) {
                $errors[] = $check['error'] ?? 'Image invalide.';
            } else {
                $uploadDir = ROOT_PATH . '/assets/images/uploads';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }
                $filename = 'plat_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $check['ext'];
                $target = $uploadDir . '/' . $filename;
                if (move_uploaded_file($file['tmp_name'], $target)) {
                    $data['image'] = 'assets/images/uploads/' . $filename;
                } else {
                    $errors[] = 'Impossible d\'enregistrer l\'image téléversée.';
                }
            }
        }

        return [$data, $errors];
    }
}
