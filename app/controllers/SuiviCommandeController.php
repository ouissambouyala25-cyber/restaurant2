<?php
/**
 * D15 (Benchinech) : Suivi des statuts de commande (côté client et gestion admin).
 */

class SuiviCommandeController extends Controller
{
    private CommandeModel $commandeModel;

    public function __construct()
    {
        $this->commandeModel = new CommandeModel();
    }

    /**
     * Page publique permettant au client de suivre l'état de sa commande par numéro (+ e-mail si invité).
     */
    public function suiviClient(): void
    {
        $numero = strtoupper(trim((string) ($_GET['numero'] ?? '')));
        $email  = mb_strtolower(trim((string) ($_GET['email'] ?? '')));
        $commande = null;
        $lignes   = [];
        $erreur   = null;

        if ($numero !== '') {
            $found = $this->commandeModel->findByNumero($numero);
            $user  = currentUser();
            $authorized = $found && (
                isAdmin()
                || (($_SESSION['last_commande_numero'] ?? '') === $found['numero_confirmation'])
                || ($user && ((int) $found['utilisateur_id'] === (int) $user['id'] || strcasecmp($found['email_client'], $user['email']) === 0))
                || ($email !== '' && strcasecmp($found['email_client'], $email) === 0)
            );

            if ($authorized) {
                $commande = $found;
                $lignes   = $this->commandeModel->getLignes((int) $found['id']);
            } elseif ($found && $email === '') {
                $erreur = 'Pour protéger vos données, saisissez également l\'adresse e-mail utilisée lors de la commande.';
            } else {
                $erreur = 'Aucune commande trouvée avec ces informations.';
            }
        }

        $this->render('commandes/suivi', [
            'pageTitle' => 'Suivre ma commande — Maison Sève',
            'commande'  => $commande,
            'lignes'    => $lignes,
            'numero'    => $numero,
            'email'     => $email,
            'erreur'    => $erreur,
            'extraCss'  => ['assets/css/panier.css'],
        ]);
    }

    /**
     * Liste des commandes côté administrateur.
     */
    public function adminIndex(): void
    {
        $this->requireAdmin();
        $statut    = trim((string) ($_GET['statut'] ?? 'toutes'));
        $recherche = trim((string) ($_GET['q'] ?? ''));

        $commandes = $this->commandeModel->getAllAdmin($statut, $recherche);
        foreach ($commandes as &$c) {
            $c['lignes'] = $this->commandeModel->getLignes((int) $c['id']);
        }
        unset($c);

        $this->render('admin/commandes/index', [
            'pageTitle' => 'Gestion des commandes — Administration',
            'commandes' => $commandes,
            'statut'    => $statut,
            'recherche' => $recherche,
            'extraCss'  => ['assets/css/admin.css', 'assets/css/panier.css'],
        ]);
    }

    /**
     * Mise à jour du statut de la commande et du paiement par l'administrateur.
     */
    public function adminUpdateStatut(): void
    {
        $this->requireAdmin();
        $id             = (int) ($_POST['id'] ?? 0);
        $statut         = (string) ($_POST['statut'] ?? '');
        $statutPaiement = (string) ($_POST['statut_paiement'] ?? '');

        $statutsValides = ['nouvelle', 'en_preparation', 'prete', 'en_livraison', 'terminee', 'annulee'];
        $paiementsValides = ['en_attente', 'paye', 'annule'];

        if ($id <= 0 || !Validator::inList($statut, $statutsValides)) {
            setFlash('error', 'Statut de commande invalide.');
            $this->redirect('admin-commandes');
        }

        $sp = Validator::inList($statutPaiement, $paiementsValides) ? $statutPaiement : null;
        $this->commandeModel->updateStatut($id, $statut, $sp);
        setFlash('success', 'Le statut de la commande a été mis à jour.');
        $this->redirect('admin-commandes');
    }
}
