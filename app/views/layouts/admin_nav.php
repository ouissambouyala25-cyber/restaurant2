<?php
/**
 * D17 (Benchinech) : Navigation commune de l'espace administrateur.
 */
$currentPage = isset($_GET['page']) ? (string) $_GET['page'] : '';
?>
<div class="admin-header-bar">
    <div class="container">
        <div class="admin-header-top">
            <div>
                <span class="eyebrow eyebrow-left" style="color: var(--gold); margin-bottom: 0.25rem;">Espace administrateur</span>
                <h1>Pilotage Maison Sève</h1>
            </div>
            <a href="<?= e(url('accueil')) ?>" class="btn btn-outline-light btn-sm">Voir le site public</a>
        </div>
        <nav class="admin-nav-tabs" aria-label="Navigation administration">
            <a href="<?= e(url('admin-dashboard')) ?>" class="admin-tab <?= $currentPage === 'admin-dashboard' ? 'active' : '' ?>">Tableau de bord</a>
            <a href="<?= e(url('admin-commandes')) ?>" class="admin-tab <?= $currentPage === 'admin-commandes' ? 'active' : '' ?>">Commandes</a>
            <a href="<?= e(url('admin-reservations')) ?>" class="admin-tab <?= $currentPage === 'admin-reservations' ? 'active' : '' ?>">Réservations</a>
            <a href="<?= e(url('admin-plats')) ?>" class="admin-tab <?= str_starts_with($currentPage, 'admin-plat') ? 'active' : '' ?>">Menu &amp; Plats</a>
            <a href="<?= e(url('admin-tables')) ?>" class="admin-tab <?= str_starts_with($currentPage, 'admin-table') ? 'active' : '' ?>">Tables</a>
            <a href="<?= e(url('admin-horaires')) ?>" class="admin-tab <?= str_starts_with($currentPage, 'admin-horaire') || str_starts_with($currentPage, 'admin-creneau') ? 'active' : '' ?>">Horaires &amp; Créneaux</a>
        </nav>
    </div>
</div>
