<?php
/**
 * D01 (Bouyala) : Vue d'erreur générique (404 / 403 / 500).
 */
?>
<div class="container">
    <div class="card error-card">
        <div class="error-code"><?= (int) ($errorCode ?? 404) ?></div>
        <h1><?= e(($errorCode ?? 404) === 403 ? 'Accès refusé' : 'Page introuvable') ?></h1>
        <p><?= e($errorMessage ?? 'La page demandée n\'existe pas ou a été déplacée.') ?></p>
        <div class="mt-3" style="display:flex; gap:0.75rem; justify-content:center; flex-wrap:wrap;">
            <a href="<?= e(url('accueil')) ?>" class="btn btn-green">Retour à l'accueil</a>
            <a href="<?= e(url('menu')) ?>" class="btn btn-outline">Consulter la carte</a>
        </div>
    </div>
</div>
