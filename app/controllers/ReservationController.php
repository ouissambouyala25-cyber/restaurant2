<?php
/**
 * D10 / D11 / D12 (Bouyala & Benchinech) : Réservation de tables.
 * - Formulaire client (D10)
 * - Vérification de disponibilité en temps réel + serveur (D11)
 * - Confirmation avec numéro unique et annulation (D12)
 */

class ReservationController extends Controller
{
    private ReservationModel $reservationModel;
    private DisponibiliteModel $dispoModel;
    private HoraireModel $horaireModel;
    private TableModel $tableModel;

    public function __construct()
    {
        $this->reservationModel = new ReservationModel();
        $this->dispoModel       = new DisponibiliteModel();
        $this->horaireModel     = new HoraireModel();
        $this->tableModel       = new TableModel();
    }

    public function form(): void
    {
        $user = currentUser();
        $dateDefaut = date('Y-m-d', strtotime('+1 day'));
        $nbDefaut   = 2;
        $maxCap     = max(2, $this->tableModel->getMaxCapacite());

        $this->render('reservations/form', [
            'pageTitle' => 'Réserver une table — Maison Sève',
            'horaires'  => $this->horaireModel->getHoraires(),
            'creneaux'  => $this->dispoModel->getCreneauxAvecDisponibilite($dateDefaut, $nbDefaut),
            'maxCap'    => $maxCap,
            'old'       => [
                'date_reservation'  => $dateDefaut,
                'heure_reservation' => '',
                'nb_personnes'      => $nbDefaut,
                'nom_client'        => $user ? trim($user['prenom'] . ' ' . $user['nom']) : '',
                'email_client'      => $user['email'] ?? '',
                'telephone_client'  => $user['telephone'] ?? '',
                'commentaire'       => '',
            ],
            'errors'    => [],
            'extraCss'  => ['assets/css/reservation.css'],
            'extraJs'   => ['assets/js/reservation.js'],
        ]);
    }

    /**
     * Point d'accès JSON utilisé par assets/js/reservation.js (D11).
     */
    public function checkDisponibilite(): void
    {
        $date = trim((string) ($_GET['date'] ?? ''));
        $nb   = (int) ($_GET['personnes'] ?? 2);

        if (!Validator::futureOrToday($date)) {
            $this->json(['ok' => false, 'message' => 'Veuillez choisir une date valide (aujourd\'hui ou ultérieure).', 'creneaux' => []]);
        }
        if (!Validator::positiveInt($nb, 1, 20)) {
            $this->json(['ok' => false, 'message' => 'Nombre de personnes invalide.', 'creneaux' => []]);
        }

        $creneaux = $this->dispoModel->getCreneauxAvecDisponibilite($date, $nb);
        if (empty($creneaux)) {
            $this->json([
                'ok'       => true,
                'ouvert'   => false,
                'message'  => 'Le restaurant est fermé à cette date. Merci de choisir un autre jour.',
                'creneaux' => [],
            ]);
        }

        $nbDisponibles = count(array_filter($creneaux, static fn (array $c): bool => $c['disponible']));
        $this->json([
            'ok'       => true,
            'ouvert'   => true,
            'message'  => $nbDisponibles > 0
                ? "{$nbDisponibles} créneau(x) disponible(s) pour {$nb} personne(s)."
                : "Complet pour {$nb} personne(s) à cette date.",
            'creneaux' => $creneaux,
        ]);
    }

    public function submit(): void
    {
        $user = currentUser();
        $data = [
            'date_reservation'  => trim((string) ($_POST['date_reservation'] ?? '')),
            'heure_reservation' => trim((string) ($_POST['heure_reservation'] ?? '')),
            'nb_personnes'      => (int) ($_POST['nb_personnes'] ?? 0),
            'nom_client'        => trim((string) ($_POST['nom_client'] ?? '')),
            'email_client'      => mb_strtolower(trim((string) ($_POST['email_client'] ?? ''))),
            'telephone_client'  => trim((string) ($_POST['telephone_client'] ?? '')),
            'commentaire'       => trim((string) ($_POST['commentaire'] ?? '')),
        ];

        $maxCap = max(2, $this->tableModel->getMaxCapacite());
        $errors = [];

        if (!Validator::futureOrToday($data['date_reservation'])) {
            $errors[] = 'Veuillez sélectionner une date aujourd\'hui ou ultérieure.';
        }
        if (!Validator::time($data['heure_reservation'])) {
            $errors[] = 'Veuillez sélectionner un créneau horaire.';
        }
        if (!Validator::positiveInt($data['nb_personnes'], 1, $maxCap)) {
            $errors[] = "Le nombre de personnes doit être compris entre 1 et {$maxCap}.";
        }
        if (!Validator::required($data['nom_client']) || !Validator::maxLength($data['nom_client'], 120)) {
            $errors[] = 'Veuillez indiquer votre nom complet.';
        }
        if (!Validator::email($data['email_client'])) {
            $errors[] = 'Veuillez indiquer une adresse e-mail valide.';
        }
        if (!Validator::phone($data['telephone_client'])) {
            $errors[] = 'Veuillez indiquer un numéro de téléphone valide.';
        }
        if (!Validator::maxLength($data['commentaire'], 500)) {
            $errors[] = 'Votre demande particulière ne doit pas dépasser 500 caractères.';
        }

        // Vérification stricte de l'heure non passée si la date est aujourd'hui
        if (empty($errors) && $data['date_reservation'] === date('Y-m-d')) {
            $heureSql = strlen($data['heure_reservation']) === 5 ? $data['heure_reservation'] . ':00' : $data['heure_reservation'];
            if (($data['date_reservation'] . ' ' . $heureSql) <= date('Y-m-d H:i:s')) {
                $errors[] = 'Ce créneau horaire est déjà passé pour aujourd\'hui.';
            }
        }

        // Vérification de disponibilité côté serveur (D11)
        $tableLibre = null;
        if (empty($errors)) {
            $tableLibre = $this->dispoModel->trouverTableDisponible(
                $data['date_reservation'],
                $data['heure_reservation'],
                $data['nb_personnes']
            );
            if ($tableLibre === null) {
                $errors[] = 'Désolé, aucune table n\'est disponible pour ce créneau et ce nombre de personnes. Merci d\'en choisir un autre.';
            }
        }

        if (!empty($errors)) {
            $datePourCreneaux = Validator::futureOrToday($data['date_reservation'])
                ? $data['date_reservation']
                : date('Y-m-d', strtotime('+1 day'));
            $nbPourCreneaux = max(1, $data['nb_personnes']);

            $this->render('reservations/form', [
                'pageTitle' => 'Réserver une table — Maison Sève',
                'horaires'  => $this->horaireModel->getHoraires(),
                'creneaux'  => $this->dispoModel->getCreneauxAvecDisponibilite($datePourCreneaux, $nbPourCreneaux),
                'maxCap'    => $maxCap,
                'old'       => $data,
                'errors'    => $errors,
                'extraCss'  => ['assets/css/reservation.css'],
                'extraJs'   => ['assets/js/reservation.js'],
            ]);
            return;
        }

        // Création avec numéro unique de confirmation (D12)
        $numero = $this->generateCode('RES');
        $resId = $this->reservationModel->create([
            'numero_confirmation' => $numero,
            'utilisateur_id'      => $user['id'] ?? null,
            'table_id'            => (int) $tableLibre['id'],
            'date_reservation'    => $data['date_reservation'],
            'heure_reservation'   => $data['heure_reservation'],
            'nb_personnes'        => $data['nb_personnes'],
            'nom_client'          => $data['nom_client'],
            'email_client'        => $data['email_client'],
            'telephone_client'    => $data['telephone_client'],
            'commentaire'         => $data['commentaire'],
            'statut'              => 'confirmee',
        ]);

        $reservation = $this->reservationModel->findById($resId);
        // Stocke le numéro en session pour autoriser l'affichage du récapitulatif immédiat
        $_SESSION['last_reservation_numero'] = $numero;

        // Envoi non bloquant de l'e-mail de confirmation (D19)
        if ($reservation) {
            Mailer::envoyerConfirmationReservation($reservation);
        }

        setFlash('success', 'Votre réservation est confirmée ! Conservez bien votre numéro : ' . $numero);
        $this->redirect('reservation-confirmation', ['numero' => $numero]);
    }

    public function confirmation(): void
    {
        $numero = strtoupper(trim((string) ($_GET['numero'] ?? '')));
        $reservation = $numero !== '' ? $this->reservationModel->findByNumero($numero) : null;

        if (!$reservation) {
            setFlash('error', 'Réservation introuvable.');
            $this->redirect('reservation');
        }

        // Contrôle d'accès minimal : session courante, propriétaire connecté ou admin
        $user = currentUser();
        $isOwner = ($user && ((int) $reservation['utilisateur_id'] === (int) $user['id'] || strcasecmp($reservation['email_client'], $user['email']) === 0));
        $isRecent = (($_SESSION['last_reservation_numero'] ?? '') === $reservation['numero_confirmation']);
        if (!$isOwner && !$isRecent && !isAdmin()) {
            setFlash('warning', 'Veuillez rechercher votre réservation avec votre numéro et votre e-mail.');
            $this->redirect('annuler-reservation');
        }

        $this->render('reservations/confirmation', [
            'pageTitle'   => 'Confirmation de réservation — Maison Sève',
            'reservation' => $reservation,
            'extraCss'    => ['assets/css/reservation.css'],
        ]);
    }

    public function showCancelForm(): void
    {
        $numero = strtoupper(trim((string) ($_GET['numero'] ?? '')));
        $email  = mb_strtolower(trim((string) ($_GET['email'] ?? '')));
        $reservation = null;
        $erreur = null;

        if ($numero !== '' && $email !== '') {
            $found = $this->reservationModel->findByNumero($numero);
            if ($found && strcasecmp($found['email_client'], $email) === 0) {
                $reservation = $found;
            } else {
                $erreur = 'Aucune réservation ne correspond à ce numéro et cette adresse e-mail.';
            }
        }

        $this->render('reservations/annulation', [
            'pageTitle'   => 'Consulter ou annuler une réservation — Maison Sève',
            'reservation' => $reservation,
            'numero'      => $numero,
            'email'       => $email,
            'erreur'      => $erreur,
            'extraCss'    => ['assets/css/reservation.css'],
        ]);
    }

    public function cancel(): void
    {
        $numero = strtoupper(trim((string) ($_POST['numero'] ?? '')));
        $email  = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $redirectTo = (string) ($_POST['redirect_to'] ?? 'annuler-reservation');

        $reservation = $numero !== '' ? $this->reservationModel->findByNumero($numero) : null;
        if (!$reservation) {
            setFlash('error', 'Réservation introuvable.');
            $this->redirect('annuler-reservation');
        }

        $user = currentUser();
        $authorized = isAdmin()
            || ($user && ((int) $reservation['utilisateur_id'] === (int) $user['id'] || strcasecmp($reservation['email_client'], $user['email']) === 0))
            || ($email !== '' && strcasecmp($reservation['email_client'], $email) === 0);

        if (!$authorized) {
            setFlash('error', 'Vérification impossible : l\'adresse e-mail ne correspond pas à cette réservation.');
            $this->redirect('annuler-reservation');
        }

        if ($this->reservationModel->annuler((int) $reservation['id'])) {
            setFlash('success', 'La réservation ' . $reservation['numero_confirmation'] . ' a bien été annulée. Le créneau est à nouveau disponible.');
        } else {
            setFlash('info', 'Cette réservation est déjà annulée ou terminée.');
        }

        if ($redirectTo === 'profil' && $user) {
            $this->redirect('profil');
        }
        $this->redirect('annuler-reservation', ['numero' => $reservation['numero_confirmation'], 'email' => $reservation['email_client']]);
    }
}
