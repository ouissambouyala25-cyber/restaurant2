<?php
/**
 * D01 (Bouyala) : En-tête HTML commun, barre de navigation et messages flash.
 */
$appName   = config('app.name', 'Maison Sève');
$user      = currentUser();
$nbPanier  = cartCount();
$flashes   = pullFlashes();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? $appName) ?></title>
    <meta name="description" content="Maison Sève : restaurant gastronomique moderne, réservation de tables en ligne et commande à emporter ou en livraison.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/components.css')) ?>">
    <?php foreach ($extraCss ?? [] as $cssFile): ?>
        <link rel="stylesheet" href="<?= e(asset($cssFile)) ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="<?= e(asset('assets/css/responsive.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e(url('accueil')) ?>" class="brand" aria-label="Accueil <?= e($appName) ?>">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span class="brand-text">
                <span class="brand-name"><?= e($appName) ?></span>
                <span class="brand-sub">Table gastronomique</span>
            </span>
        </a>

        <nav class="main-nav" id="main-nav" data-main-nav aria-label="Navigation principale">
            <a href="<?= e(url('accueil')) ?>" class="<?= isActivePage('accueil') ? 'active' : '' ?>">Accueil</a>
            <a href="<?= e(url('menu')) ?>" class="<?= isActivePage(['menu', 'plat']) ? 'active' : '' ?>">La Carte</a>
            <a href="<?= e(url('reservation')) ?>" class="<?= isActivePage(['reservation', 'reservation-confirmation']) ? 'active' : '' ?>">Réserver</a>
            <a href="<?= e(url('suivi-commande')) ?>" class="<?= isActivePage('suivi-commande') ? 'active' : '' ?>">Suivi commande</a>
            <a href="<?= e(url('annuler-reservation')) ?>" class="<?= isActivePage('annuler-reservation') ? 'active' : '' ?>">Ma réservation</a>
            <?php if ($user !== null): ?>
                <a href="<?= e(url('profil')) ?>" class="<?= isActivePage(['profil', 'profil-edit']) ? 'active' : '' ?>">Profil</a>
                <?php if (isAdmin()): ?>
                    <a href="<?= e(url('admin-dashboard')) ?>" class="<?= str_starts_with((string) ($_GET['page'] ?? ''), 'admin-') ? 'active' : '' ?>">Admin</a>
                <?php endif; ?>
                <form action="<?= e(url('logout')) ?>" method="post" class="logout-inline">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-ghost btn-sm">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login')) ?>" class="<?= isActivePage(['login', 'register']) ? 'active' : '' ?>">Connexion</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <a href="<?= e(url('panier')) ?>" class="cart-link" aria-label="Voir mon panier">
                <span>Panier</span>
                <span class="cart-badge"><?= $nbPanier ?></span>
            </a>
            <a href="<?= e(url('reservation')) ?>" class="btn btn-green btn-sm btn-hide-mobile">Réserver</a>
            <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="main-nav" aria-label="Ouvrir le menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</header>

<main>
    <?php if (!empty($flashes)): ?>
        <div class="container flash-container" role="status" aria-live="polite">
            <?php foreach ($flashes as $flash): ?>
                <?php $type = in_array($flash['type'], ['success', 'error', 'warning', 'info'], true) ? $flash['type'] : 'info'; ?>
                <div class="alert alert-<?= e($type) ?>">
                    <span><?= e($flash['message']) ?></span>
                    <button type="button" class="alert-close" data-alert-close aria-label="Fermer">&times;</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
