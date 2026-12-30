<?php
/**
 * D01 (Bouyala) : Contrôleur de la page d'accueil gastronomique.
 */

class AccueilController extends Controller
{
    public function index(): void
    {
        $platModel = new PlatModel();
        $horaireModel = new HoraireModel();

        $this->render('accueil/index', [
            'pageTitle'  => 'Maison Sève — Table gastronomique & commande en ligne',
            'signatures' => $platModel->getSignatures(4),
            'horaires'   => $horaireModel->getHoraires(),
            'extraCss'   => ['assets/css/menu.css'],
        ]);
    }
}
