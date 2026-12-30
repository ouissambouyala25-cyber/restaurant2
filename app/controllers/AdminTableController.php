<?php
/**
 * D07 (Bouyala) : Contrôleur CRUD des tables du restaurant (espace administrateur).
 */

class AdminTableController extends Controller
{
    private TableModel $tableModel;

    public function __construct()
    {
        $this->tableModel = new TableModel();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $tables = $this->tableModel->getAll(false);

        $this->render('admin/tables/index', [
            'pageTitle'      => 'Gestion des tables — Administration',
            'tables'         => $tables,
            'capaciteTotale' => $this->tableModel->getCapaciteTotale(),
            'extraCss'       => ['assets/css/admin.css', 'assets/css/tables.css'],
        ]);
    }

    public function createForm(): void
    {
        $this->requireAdmin();
        $this->render('admin/tables/form', [
            'pageTitle' => 'Ajouter une table — Administration',
            'table'     => [
                'id' => 0, 'numero' => '', 'nom' => '', 'capacite' => 4,
                'zone' => 'salle', 'statut' => 'active', 'description' => '',
            ],
            'errors'    => [],
            'isEdit'    => false,
            'extraCss'  => ['assets/css/admin.css', 'assets/css/tables.css'],
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        [$data, $errors] = $this->validateTable($_POST);
        if (!empty($errors)) {
            $this->render('admin/tables/form', [
                'pageTitle' => 'Ajouter une table — Administration',
                'table'     => $data,
                'errors'    => $errors,
                'isEdit'    => false,
                'extraCss'  => ['assets/css/admin.css', 'assets/css/tables.css'],
            ]);
            return;
        }

        $this->tableModel->create($data);
        setFlash('success', 'La table ' . strtoupper($data['numero']) . ' a été ajoutée.');
        $this->redirect('admin-tables');
    }

    public function editForm(): void
    {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $table = $id > 0 ? $this->tableModel->findById($id) : null;
        if (!$table) {
            setFlash('error', 'Table introuvable.');
            $this->redirect('admin-tables');
        }

        $this->render('admin/tables/form', [
            'pageTitle' => 'Modifier une table — Administration',
            'table'     => $table,
            'errors'    => [],
            'isEdit'    => true,
            'extraCss'  => ['assets/css/admin.css', 'assets/css/tables.css'],
        ]);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0 || !$this->tableModel->findById($id)) {
            setFlash('error', 'Table introuvable.');
            $this->redirect('admin-tables');
        }

        [$data, $errors] = $this->validateTable($_POST, $id);
        $data['id'] = $id;

        if (!empty($errors)) {
            $this->render('admin/tables/form', [
                'pageTitle' => 'Modifier une table — Administration',
                'table'     => $data,
                'errors'    => $errors,
                'isEdit'    => true,
                'extraCss'  => ['assets/css/admin.css', 'assets/css/tables.css'],
            ]);
            return;
        }

        $this->tableModel->update($id, $data);
        setFlash('success', 'La table ' . strtoupper($data['numero']) . ' a été mise à jour.');
        $this->redirect('admin-tables');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && $this->tableModel->delete($id)) {
            setFlash('success', 'La table a été supprimée.');
        } else {
            setFlash('error', 'Impossible de supprimer cette table.');
        }
        $this->redirect('admin-tables');
    }

    private function validateTable(array $input, ?int $excludeId = null): array
    {
        $data = [
            'numero'      => trim((string) ($input['numero'] ?? '')),
            'nom'         => trim((string) ($input['nom'] ?? '')),
            'capacite'    => (int) ($input['capacite'] ?? 0),
            'zone'        => (string) ($input['zone'] ?? 'salle'),
            'statut'      => (string) ($input['statut'] ?? 'active'),
            'description' => trim((string) ($input['description'] ?? '')),
        ];

        $errors = [];
        if (!Validator::required($data['numero']) || !Validator::maxLength($data['numero'], 20)) {
            $errors[] = 'Le numéro de table est obligatoire (ex : T09).';
        } elseif ($this->tableModel->numeroExists($data['numero'], $excludeId)) {
            $errors[] = 'Ce numéro de table existe déjà.';
        }
        if (!Validator::required($data['nom']) || !Validator::maxLength($data['nom'], 80)) {
            $errors[] = 'Le nom de la table est obligatoire.';
        }
        if (!Validator::positiveInt($data['capacite'], 1, 20)) {
            $errors[] = 'La capacité doit être comprise entre 1 et 20 personnes.';
        }
        if (!Validator::inList($data['zone'], ['salle', 'terrasse', 'salon'])) {
            $errors[] = 'La zone sélectionnée est invalide.';
        }
        if (!Validator::inList($data['statut'], ['active', 'maintenance'])) {
            $errors[] = 'Le statut sélectionné est invalide.';
        }

        return [$data, $errors];
    }
}
