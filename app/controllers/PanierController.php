<?php
/**
 * D13 (Benchinech) : Contrôleur du panier de commande (ajout, modification quantités, suppression, vidage).
 */

class PanierController extends Controller
{
    private PanierModel $panierModel;

    public function __construct()
    {
        $this->panierModel = new PanierModel();
    }

    public function index(): void
    {
        $details = $this->panierModel->getDetails();
        $livraisonActive = getParametre('livraison_active', '1') === '1';
        $fraisLivraison  = (float) getParametre('frais_livraison', '3.50');

        $this->render('panier/index', [
            'pageTitle'       => 'Mon Panier — Maison Sève',
            'items'           => $details['items'],
            'sousTotal'       => $details['sous_total'],
            'nbArticles'      => $details['nb_articles'],
            'livraisonActive' => $livraisonActive,
            'fraisLivraison'  => $fraisLivraison,
            'extraCss'        => ['assets/css/panier.css'],
            'extraJs'         => ['assets/js/panier.js'],
        ]);
    }

    public function add(): void
    {
        $platId   = (int) ($_POST['plat_id'] ?? 0);
        $quantite = max(1, min(20, (int) ($_POST['quantite'] ?? 1)));

        if ($platId > 0 && $this->panierModel->ajouter($platId, $quantite)) {
            setFlash('success', 'Article ajouté à votre panier.');
        } else {
            setFlash('error', 'Ce plat n\'est pas disponible actuellement.');
        }

        $returnTo = (string) ($_POST['return_to'] ?? 'panier');
        if ($returnTo === 'menu') {
            $this->redirect('menu');
        } elseif ($returnTo === 'detail' && $platId > 0) {
            $this->redirect('plat', ['id' => $platId]);
        }
        $this->redirect('panier');
    }

    public function update(): void
    {
        $quantites = $_POST['quantites'] ?? [];
        if (is_array($quantites)) {
            foreach ($quantites as $platId => $qty) {
                $this->panierModel->definirQuantite((int) $platId, (int) $qty);
            }
            setFlash('success', 'Votre panier a été mis à jour.');
        }
        $this->redirect('panier');
    }

    public function remove(): void
    {
        $platId = (int) ($_POST['plat_id'] ?? 0);
        if ($platId > 0) {
            $this->panierModel->supprimer($platId);
            setFlash('info', 'Article retiré du panier.');
        }
        $this->redirect('panier');
    }

    public function clear(): void
    {
        $this->panierModel->vider();
        setFlash('info', 'Votre panier a été vidé.');
        $this->redirect('panier');
    }
}
