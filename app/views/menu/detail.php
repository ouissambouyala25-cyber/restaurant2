<?php
/**
 * D04 (Benchinech) : Page de détail d'un plat avec ajout au panier.
 */
?>
<section class="section" style="padding-top: 2.5rem;">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d'Ariane">
            <a href="<?= e(url('accueil')) ?>">Accueil</a>
            <span>/</span>
            <a href="<?= e(url('menu')) ?>">La Carte</a>
            <span>/</span>
            <a href="<?= e(url('menu', ['categorie' => $plat['categorie_slug']])) ?>"><?= e($plat['categorie_nom']) ?></a>
            <span>/</span>
            <span><?= e($plat['nom']) ?></span>
        </nav>

        <div class="dish-detail-grid">
            <div class="dish-detail-media">
                <img src="<?= e(asset($plat['image'] ?: 'assets/images/plat-risotto.jpg')) ?>" alt="<?= e($plat['nom']) ?>">
            </div>

            <div>
                <span class="eyebrow eyebrow-left"><?= e($plat['categorie_nom']) ?></span>
                <h1 style="font-size: clamp(1.9rem, 3vw, 2.5rem);"><?= e($plat['nom']) ?></h1>
                <div class="dish-detail-price"><?= e(formatPrice($plat['prix'])) ?></div>
                <p style="font-size: 1.03rem; color: var(--ink);"><?= nl2br(e($plat['description'])) ?></p>

                <div class="dish-meta-box">
                    <div><strong>Disponibilité :</strong> <span class="badge badge-green">Disponible aujourd'hui</span></div>
                    <?php if (!empty($plat['allergenes'])): ?>
                        <div class="mt-1"><strong>Allergènes :</strong> <?= e($plat['allergenes']) ?></div>
                    <?php endif; ?>
                </div>

                <form action="<?= e(url('panier-add')) ?>" method="post" class="detail-add-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="plat_id" value="<?= (int) $plat['id'] ?>">
                    <input type="hidden" name="return_to" value="panier">
                    <label for="quantite" class="sr-only">Quantité</label>
                    <input type="number" id="quantite" name="quantite" value="1" min="1" max="20" class="form-control qty-input">
                    <button type="submit" class="btn btn-primary btn-lg">Ajouter au panier</button>
                    <a href="<?= e(url('menu')) ?>" class="btn btn-outline">Retour à la carte</a>
                </form>
            </div>
        </div>

        <?php if (!empty($suggestions)): ?>
            <div class="mt-4" style="padding-top: 2rem;">
                <h2 class="mb-3">Dans la même catégorie</h2>
                <div class="dishes-grid">
                    <?php foreach ($suggestions as $item): ?>
                        <article class="dish-card">
                            <a href="<?= e(url('plat', ['id' => (int) $item['id']])) ?>" class="dish-media">
                                <img src="<?= e(asset($item['image'] ?: 'assets/images/plat-risotto.jpg')) ?>" alt="<?= e($item['nom']) ?>" loading="lazy">
                            </a>
                            <div class="dish-body">
                                <div class="dish-head">
                                    <h3><a href="<?= e(url('plat', ['id' => (int) $item['id']])) ?>"><?= e($item['nom']) ?></a></h3>
                                    <span class="dish-price"><?= e(formatPrice($item['prix'])) ?></span>
                                </div>
                                <p class="dish-desc"><?= e($item['description_courte']) ?></p>
                                <a href="<?= e(url('plat', ['id' => (int) $item['id']])) ?>" class="btn btn-outline btn-sm">Découvrir</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
