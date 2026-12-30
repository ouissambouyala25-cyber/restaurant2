<?php
/**
 * D04 (Benchinech) : Vue publique du menu par catégories (plats disponibles uniquement).
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Cuisine de saison</span>
        <h1>La Carte</h1>
        <p>Sélectionnez vos plats préférés par catégorie. Seuls les plats disponibles aujourd'hui sont présentés.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="menu-toolbar">
            <div class="category-pills" role="navigation" aria-label="Filtrer par catégorie">
                <a href="<?= e(url('menu')) ?>" class="pill <?= $categorieActive === 'toutes' ? 'active' : '' ?>">Toutes</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= e(url('menu', ['categorie' => $cat['slug']])) ?>"
                       class="pill <?= $categorieActive === $cat['slug'] ? 'active' : '' ?>">
                        <?= e($cat['nom']) ?>
                        <small>(<?= (int) $cat['nb_plats_dispo'] ?>)</small>
                    </a>
                <?php endforeach; ?>
            </div>

            <form action="index.php" method="get" class="menu-search" role="search">
                <input type="hidden" name="page" value="menu">
                <?php if ($categorieActive !== 'toutes'): ?>
                    <input type="hidden" name="categorie" value="<?= e($categorieActive) ?>">
                <?php endif; ?>
                <input type="search" name="q" class="form-control" placeholder="Rechercher un plat…"
                       value="<?= e($recherche) ?>" data-menu-search aria-label="Rechercher un plat">
                <button type="submit" class="btn btn-green btn-sm">OK</button>
            </form>
        </div>

        <?php if (empty($platsParCategorie)): ?>
            <div class="empty-state">
                <h3>Aucun plat trouvé</h3>
                <p>Aucun plat disponible ne correspond à votre recherche.</p>
                <a href="<?= e(url('menu')) ?>" class="btn btn-outline mt-2">Afficher toute la carte</a>
            </div>
        <?php else: ?>
            <?php foreach ($platsParCategorie as $groupe): ?>
                <section class="menu-category-block" data-category-block>
                    <div class="menu-category-title">
                        <h2><?= e($groupe['nom']) ?></h2>
                    </div>
                    <div class="dishes-grid">
                        <?php foreach ($groupe['plats'] as $plat): ?>
                            <article class="dish-card" data-dish-card
                                     data-search="<?= e($plat['nom'] . ' ' . $plat['description_courte']) ?>">
                                <a href="<?= e(url('plat', ['id' => (int) $plat['id']])) ?>" class="dish-media">
                                    <img src="<?= e(asset($plat['image'] ?: 'assets/images/plat-risotto.jpg')) ?>"
                                         alt="<?= e($plat['nom']) ?>" loading="lazy">
                                    <?php if (!empty($plat['est_signature'])): ?>
                                        <span class="dish-tag">Signature</span>
                                    <?php endif; ?>
                                </a>
                                <div class="dish-body">
                                    <div class="dish-head">
                                        <h3>
                                            <a href="<?= e(url('plat', ['id' => (int) $plat['id']])) ?>"><?= e($plat['nom']) ?></a>
                                        </h3>
                                        <span class="dish-price"><?= e(formatPrice($plat['prix'])) ?></span>
                                    </div>
                                    <p class="dish-desc"><?= e($plat['description_courte']) ?></p>
                                    <div class="dish-footer">
                                        <a href="<?= e(url('plat', ['id' => (int) $plat['id']])) ?>" class="btn btn-outline btn-sm">Détails</a>
                                        <form action="<?= e(url('panier-add')) ?>" method="post">
                                            <?= Csrf::field() ?>
                                            <input type="hidden" name="plat_id" value="<?= (int) $plat['id'] ?>">
                                            <input type="hidden" name="quantite" value="1">
                                            <input type="hidden" name="return_to" value="menu">
                                            <button type="submit" class="btn btn-primary btn-sm">+ Panier</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
