<?php
/**
 * D09 (Benchinech) : Contrôleur CRUD des horaires d'ouverture et des créneaux de réservation.
 */

class AdminHoraireController extends Controller
{
    private HoraireModel $horaireModel;

    public function __construct()
    {
        $this->horaireModel = new HoraireModel();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/horaires/index', [
            'pageTitle' => 'Horaires & créneaux — Administration',
            'horaires'  => $this->horaireModel->getHoraires(),
            'creneaux'  => $this->horaireModel->getCreneaux(false),
            'extraCss'  => ['assets/css/admin.css', 'assets/css/horaires.css'],
        ]);
    }

    public function updateHoraires(): void
    {
        $this->requireAdmin();
        $jours = $_POST['horaires'] ?? [];
        if (!is_array($jours)) {
            $this->redirect('admin-horaires');
        }

        $errors = [];
        foreach ($jours as $jour => $values) {
            $j = (int) $jour;
            if ($j < 1 || $j > 7 || !is_array($values)) {
                continue;
            }
            $estFerme = !empty($values['est_ferme']);
            if (!$estFerme) {
                $mo = trim((string) ($values['midi_ouverture'] ?? ''));
                $mf = trim((string) ($values['midi_fermeture'] ?? ''));
                $so = trim((string) ($values['soir_ouverture'] ?? ''));
                $sf = trim((string) ($values['soir_fermeture'] ?? ''));

                if (($mo !== '' && !Validator::time($mo)) || ($mf !== '' && !Validator::time($mf))) {
                    $errors[] = 'Horaires du midi invalides pour ' . nomJour($j) . '.';
                    continue;
                }
                if (($so !== '' && !Validator::time($so)) || ($sf !== '' && !Validator::time($sf))) {
                    $errors[] = 'Horaires du soir invalides pour ' . nomJour($j) . '.';
                    continue;
                }
                if ($mo !== '' && $mf !== '' && $mo >= $mf) {
                    $errors[] = 'L\'ouverture du midi doit précéder la fermeture pour ' . nomJour($j) . '.';
                    continue;
                }
                if ($so !== '' && $sf !== '' && $so >= $sf) {
                    $errors[] = 'L\'ouverture du soir doit précéder la fermeture pour ' . nomJour($j) . '.';
                    continue;
                }
            }

            $this->horaireModel->updateHoraire($j, [
                'est_ferme'      => $estFerme ? 1 : 0,
                'midi_ouverture' => $values['midi_ouverture'] ?? null,
                'midi_fermeture' => $values['midi_fermeture'] ?? null,
                'soir_ouverture' => $values['soir_ouverture'] ?? null,
                'soir_fermeture' => $values['soir_fermeture'] ?? null,
            ]);
        }

        if (!empty($errors)) {
            setFlash('error', implode(' ', $errors));
        } else {
            setFlash('success', 'Les horaires d\'ouverture ont été enregistrés.');
        }
        $this->redirect('admin-horaires');
    }

    public function createCreneauForm(): void
    {
        $this->requireAdmin();
        $this->render('admin/horaires/form', [
            'pageTitle' => 'Ajouter un créneau — Administration',
            'creneau'   => ['id' => 0, 'service' => 'soir', 'heure' => '19:00', 'actif' => 1],
            'errors'    => [],
            'isEdit'    => false,
            'extraCss'  => ['assets/css/admin.css', 'assets/css/horaires.css'],
        ]);
    }

    public function storeCreneau(): void
    {
        $this->requireAdmin();
        $service = (string) ($_POST['service'] ?? '');
        $heure   = trim((string) ($_POST['heure'] ?? ''));
        $actif   = !empty($_POST['actif']);

        $errors = [];
        if (!Validator::inList($service, ['midi', 'soir'])) {
            $errors[] = 'Service invalide (midi ou soir).';
        }
        if (!Validator::time($heure)) {
            $errors[] = 'Format d\'heure invalide (ex : 19:30).';
        } elseif ($this->horaireModel->creneauExists($service, $heure)) {
            $errors[] = 'Ce créneau existe déjà pour ce service.';
        }

        if (!empty($errors)) {
            $this->render('admin/horaires/form', [
                'pageTitle' => 'Ajouter un créneau — Administration',
                'creneau'   => ['id' => 0, 'service' => $service, 'heure' => $heure, 'actif' => $actif ? 1 : 0],
                'errors'    => $errors,
                'isEdit'    => false,
                'extraCss'  => ['assets/css/admin.css', 'assets/css/horaires.css'],
            ]);
            return;
        }

        $this->horaireModel->createCreneau($service, $heure, $actif);
        setFlash('success', 'Le créneau de ' . substr($heure, 0, 5) . ' (' . $service . ') a été ajouté.');
        $this->redirect('admin-horaires');
    }

    public function toggleCreneau(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            $this->horaireModel->toggleCreneau($id);
            setFlash('success', 'Le statut du créneau a été mis à jour.');
        }
        $this->redirect('admin-horaires');
    }

    public function deleteCreneau(): void
    {
        $this->requireAdmin();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && $this->horaireModel->deleteCreneau($id)) {
            setFlash('success', 'Le créneau a été supprimé.');
        } else {
            setFlash('error', 'Impossible de supprimer ce créneau.');
        }
        $this->redirect('admin-horaires');
    }
}
