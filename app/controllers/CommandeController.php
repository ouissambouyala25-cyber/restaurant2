<?php
/**
 * D14 (Bouyala) : Validation de la commande (retrait ou livraison, paiement sur place, récapitulatif).
 */

class CommandeController extends Controller
{
    private PanierModel $panierModel;
    private CommandeModel $commandeModel;

    public function __construct()
    {
        $this->panierModel   = new PanierModel();
        $this->commandeModel = new CommandeModel();
    }

    public function checkout(): void
    {
        $details = $this->panierModel->getDetails();
        if (empty($details['items'])) {
            setFlash('warning', 'Votre panier est vide. Ajoutez des plats avant de valider votre commande.');
            $this->redirect('menu');
        }

        $user = currentUser();
        $livraisonActive = getParametre('livraison_active', '1') === '1';
        $fraisLivraison  = (float) getParametre('frais_livraison', '3.50');

        $this->render('commandes/checkout', [
            'pageTitle'       => 'Finaliser ma commande — Maison Sève',
            'items'           => $details['items'],
            'sousTotal'       => $details['sous_total'],
            'livraisonActive' => $livraisonActive,
            'fraisLivraison'  => $fraisLivraison,
            'old'             => [
                'mode_reception'    => 'retrait',
                'mode_paiement'     => 'sur_place',
                'nom_client'        => $user ? trim($user['prenom'] . ' ' . $user['nom']) : '',
                'email_client'      => $user['email'] ?? '',
                'telephone_client'  => $user['telephone'] ?? '',
                'adresse_livraison' => $user['adresse'] ?? '',
                'heure_souhaitee'   => '',
                'commentaire'       => '',
            ],
            'errors'          => [],
            'extraCss'        => ['assets/css/panier.css'],
            'extraJs'         => ['assets/js/panier.js'],
        ]);
    }

    public function submit(): void
    {
        $details = $this->panierModel->getDetails();
        if (empty($details['items'])) {
            setFlash('warning', 'Votre panier est vide.');
            $this->redirect('menu');
        }

        $user = currentUser();
        $livraisonActive = getParametre('livraison_active', '1') === '1';
        $fraisConfig     = (float) getParametre('frais_livraison', '3.50');

        $data = [
            'mode_reception'    => (string) ($_POST['mode_reception'] ?? 'retrait'),
            'mode_paiement'     => (string) ($_POST['mode_paiement'] ?? 'sur_place'),
            'nom_client'        => trim((string) ($_POST['nom_client'] ?? '')),
            'email_client'      => mb_strtolower(trim((string) ($_POST['email_client'] ?? ''))),
            'telephone_client'  => trim((string) ($_POST['telephone_client'] ?? '')),
            'adresse_livraison' => trim((string) ($_POST['adresse_livraison'] ?? '')),
            'heure_souhaitee'   => trim((string) ($_POST['heure_souhaitee'] ?? '')),
            'commentaire'       => trim((string) ($_POST['commentaire'] ?? '')),
        ];

        $errors = [];
        $modesAutorises = $livraisonActive ? ['retrait', 'livraison'] : ['retrait'];
        if (!Validator::inList($data['mode_reception'], $modesAutorises)) {
            $errors[] = 'Mode de réception invalide.';
        }
        // Version 1 : paiement sur place / à la réception recommandé par la doc fonctionnelle
        if (!Validator::inList($data['mode_paiement'], ['sur_place'])) {
            $data['mode_paiement'] = 'sur_place';
        }
        if (!Validator::required($data['nom_client']) || !Validator::maxLength($data['nom_client'], 120)) {
            $errors[] = 'Votre nom complet est obligatoire.';
        }
        if (!Validator::email($data['email_client'])) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        }
        if (!Validator::phone($data['telephone_client'])) {
            $errors[] = 'Veuillez saisir un numéro de téléphone valide.';
        }
        if ($data['mode_reception'] === 'livraison' && !Validator::required($data['adresse_livraison'])) {
            $errors[] = 'Veuillez renseigner l\'adresse de livraison.';
        }
        if ($data['heure_souhaitee'] !== '' && !Validator::time($data['heure_souhaitee'])) {
            $errors[] = 'L\'heure souhaitée n\'est pas valide.';
        }
        if (!Validator::maxLength($data['commentaire'], 500)) {
            $errors[] = 'Le commentaire ne doit pas dépasser 500 caractères.';
        }

        if (!empty($errors)) {
            $this->render('commandes/checkout', [
                'pageTitle'       => 'Finaliser ma commande — Maison Sève',
                'items'           => $details['items'],
                'sousTotal'       => $details['sous_total'],
                'livraisonActive' => $livraisonActive,
                'fraisLivraison'  => $fraisConfig,
                'old'             => $data,
                'errors'          => $errors,
                'extraCss'        => ['assets/css/panier.css'],
                'extraJs'         => ['assets/js/panier.js'],
            ]);
            return;
        }

        $frais = $data['mode_reception'] === 'livraison' ? $fraisConfig : 0.0;
        $total = round($details['sous_total'] + $frais, 2);
        $numero = $this->generateCode('CMD');

        $commandeId = $this->commandeModel->createWithItems([
            'numero_confirmation' => $numero,
            'utilisateur_id'      => $user['id'] ?? null,
            'mode_reception'      => $data['mode_reception'],
            'nom_client'          => $data['nom_client'],
            'email_client'        => $data['email_client'],
            'telephone_client'    => $data['telephone_client'],
            'adresse_livraison'   => $data['mode_reception'] === 'livraison' ? $data['adresse_livraison'] : null,
            'heure_souhaitee'     => $data['heure_souhaitee'] ?: null,
            'commentaire'         => $data['commentaire'] ?: null,
            'sous_total'          => $details['sous_total'],
            'frais_livraison'     => $frais,
            'montant_total'       => $total,
            'mode_paiement'       => $data['mode_paiement'],
        ], $details['items']);

        $commande = $this->commandeModel->findById($commandeId);
        $lignes   = $this->commandeModel->getLignes($commandeId);

        $this->panierModel->vider();
        $_SESSION['last_commande_numero'] = $numero;

        // Envoi non bloquant de l'e-mail de confirmation (D19)
        if ($commande) {
            Mailer::envoyerConfirmationCommande($commande, $lignes);
        }

        setFlash('success', 'Merci ! Votre commande ' . $numero . ' a bien été enregistrée.');
        $this->redirect('commande-confirmation', ['numero' => $numero]);
    }

    public function confirmation(): void
    {
        $numero = strtoupper(trim((string) ($_GET['numero'] ?? '')));
        $commande = $numero !== '' ? $this->commandeModel->findByNumero($numero) : null;
        if (!$commande) {
            setFlash('error', 'Commande introuvable.');
            $this->redirect('menu');
        }

        $user = currentUser();
        $isOwner = $user && ((int) $commande['utilisateur_id'] === (int) $user['id'] || strcasecmp($commande['email_client'], $user['email']) === 0);
        $isRecent = (($_SESSION['last_commande_numero'] ?? '') === $commande['numero_confirmation']);
        if (!$isOwner && !$isRecent && !isAdmin()) {
            setFlash('warning', 'Veuillez utiliser la page de suivi avec votre numéro de commande et votre e-mail.');
            $this->redirect('suivi-commande');
        }

        $this->render('commandes/confirmation', [
            'pageTitle' => 'Confirmation de commande — Maison Sève',
            'commande'  => $commande,
            'lignes'    => $this->commandeModel->getLignes((int) $commande['id']),
            'extraCss'  => ['assets/css/panier.css'],
        ]);
    }
}
