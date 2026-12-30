<?php
/**
 * D17 (Benchinech) : Tableau de bord administrateur (ventes, recettes, KPIs, activité récente).
 */

class AdminDashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $stats = new StatistiqueModel();

        $this->render('admin/dashboard', [
            'pageTitle'              => 'Tableau de bord — Administration — Maison Sève',
            'kpis'                   => $stats->getKpis(),
            'ventesParJour'          => $stats->getVentesParJour(7),
            'topPlats'               => $stats->getTopPlats(5),
            'dernieresCommandes'     => $stats->getDernieresCommandes(5),
            'prochainesReservations' => $stats->getProchainesReservations(5),
            'extraCss'               => ['assets/css/admin.css'],
        ]);
    }
}
