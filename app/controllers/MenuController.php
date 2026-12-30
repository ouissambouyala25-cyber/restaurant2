<?php
/**
 * D04 (Benchinech) : Consultation publique du menu par catégories et page détail d'un plat.
 */

class MenuController extends Controller
{
    public function index(): void
    {
        $catModel  = new CategorieModel();
        $platModel = new PlatModel();

        $categorieActive = isset($_GET['categorie']) ? trim((string) $_GET['categorie']) : 'toutes';
        $recherche       = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

        $categories = $catModel->getActiveWithAvailableDishes();
        $plats      = $platModel->getAvailable($categorieActive, $recherche);

        // Regroupement par catégorie pour un affichage clair et gastronomique
        $platsParCategorie = [];
        foreach ($plats as $plat) {
            $slug = $plat['categorie_slug'];
            if (!isset($platsParCategorie[$slug])) {
                $platsParCategorie[$slug] = [
                    'nom'   => $plat['categorie_nom'],
                    'slug'  => $slug,
                    'plats' => [],
                ];
            }
            $platsParCategorie[$slug]['plats'][] = $plat;
        }

        $this->render('menu/index', [
            'pageTitle'         => 'La Carte — Maison Sève',
            'categories'        => $categories,
            'categorieActive'   => $categorieActive,
            'recherche'         => $recherche,
            'plats'             => $plats,
            'platsParCategorie' => $platsParCategorie,
            'extraCss'          => ['assets/css/menu.css'],
            'extraJs'           => ['assets/js/menu.js'],
        ]);
    }

    public function detail(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $platModel = new PlatModel();
        $plat = $id > 0 ? $platModel->findById($id, true) : null;

        if (!$plat) {
            http_response_code(404);
            $this->render('errors/404', [
                'pageTitle'    => 'Plat introuvable — Maison Sève',
                'errorCode'    => 404,
                'errorMessage' => 'Ce plat n\'est pas disponible actuellement ou n\'existe plus sur notre carte.',
            ]);
            return;
        }

        // Suggestions de la même catégorie
        $suggestions = array_values(array_filter(
            $platModel->getAvailable($plat['categorie_slug']),
            static fn (array $p): bool => (int) $p['id'] !== (int) $plat['id']
        ));
        $suggestions = array_slice($suggestions, 0, 3);

        $this->render('menu/detail', [
            'pageTitle'   => $plat['nom'] . ' — La Carte — Maison Sève',
            'plat'        => $plat,
            'suggestions' => $suggestions,
            'extraCss'    => ['assets/css/menu.css'],
        ]);
    }
}
