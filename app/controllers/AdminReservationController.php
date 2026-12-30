<?php
/**
 * D18 (Bouyala) : Espace administrateur — gestion des réservations.
 */

class AdminReservationController extends Controller
{
    private ReservationModel $reservationModel;
    private TableModel $tableModel;

    public function __construct()
    {
        $this->reservationModel = new ReservationModel();
        $this->tableModel       = new TableModel();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $statut    = trim((string) ($_GET['statut'] ?? 'tous'));
        $date      = trim((string) ($_GET['date'] ?? ''));
        $recherche = trim((string) ($_GET['q'] ?? ''));

        $this->render('admin/reservations/index', [
            'pageTitle'    => 'Gestion des réservations — Administration',
            'reservations' => $this->reservationModel->getAllAdmin($statut, $date, $recherche),
            'tables'       => $this->tableModel->getAll(true),
            'statut'       => $statut,
            'date'         => $date,
            'recherche'    => $recherche,
            'extraCss'     => ['assets/css/admin.css'],
        ]);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $id      = (int) ($_POST['id'] ?? 0);
        $statut  = (string) ($_POST['statut'] ?? '');
        $tableId = isset($_POST['table_id']) && $_POST['table_id'] !== '' ? (int) $_POST['table_id'] : null;

        $statutsValides = ['en_attente', 'confirmee', 'terminee', 'annulee'];
        if ($id <= 0 || !Validator::inList($statut, $statutsValides)) {
            setFlash('error', 'Paramètres invalides.');
            $this->redirect('admin-reservations');
        }

        $this->reservationModel->updateStatut($id, $statut);
        if (array_key_exists('table_id', $_POST)) {
            $this->reservationModel->updateTable($id, $tableId);
        }

        setFlash('success', 'La réservation a été mise à jour.');
        $this->redirect('admin-reservations');
    }
}
