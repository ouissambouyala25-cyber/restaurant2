<?php
/**
 * D01 (Bouyala) : Page d'accueil gastronomique de Maison Sève.
 */
?>
<section class="hero">
    <img src="<?= e(asset('assets/images/hero-restaurant.jpg')) ?>" alt="Salle chaleureuse et élégante du restaurant Maison Sève" class="hero-bg">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <span class="eyebrow eyebrow-left">Cuisine de saison &amp; art de recevoir</span>
            <h1>L'émotion d'une table gastronomique, sur place ou chez vous.</h1>
            <p class="hero-lead">
                Des produits frais choisis auprès d'artisans locaux, des cuissons justes et une atmosphère apaisante. Réservez votre table en quelques instants ou composez votre commande en ligne.
            </p>
            <div class="hero-actions">
                <a href="<?= e(url('reservation')) ?>" class="btn btn-primary btn-lg">Réserver une table</a>
                <a href="<?= e(url('menu')) ?>" class="btn btn-outline-light btn-lg">Commander</a>
            </div>
            <div class="hero-highlights">
                <div class="hero-stat">
                    <strong>100 % Maison</strong>
                    <span>Préparé chaque jour en cuisine</span>
                </div>
                <div class="hero-stat">
                    <strong>Retrait &amp; Livraison</strong>
                    <span>Emballage soigné, prêt à déguster</span>
                </div>
                <div class="hero-stat">
                    <strong>Paiement sur place</strong>
                    <span>Confirmation immédiate en ligne</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-media reveal">
            <img src="<?= e(asset('assets/images/plat-bar.jpg')) ?>" alt="Filet de bar de ligne grillé et risotto au safran" loading="lazy">
            <div class="story-badge">
                <strong>De saison</strong>
                <span>Une carte courte, renouvelée au rythme des récoltes.</span>
            </div>
        </div>
        <div class="reveal">
            <span class="eyebrow eyebrow-left">Notre philosophie</span>
            <h2>Une cuisine sincère, précise et lumineuse.</h2>
            <p>
                Chez Maison Sève, chaque assiette célèbre l'équilibre entre le végétal, les produits de la mer et le terroir français. Nous privilégions les circuits courts, les herbes aromatiques fraîches et les jus lentement réduits.
            </p>
            <p>
                Que vous veniez partager un dîner en salle, profiter de notre terrasse ombragée ou déguster nos plats chez vous, notre équipe vous garantit la même exigence.
            </p>
            <div class="mt-3">
                <a href="<?= e(url('menu')) ?>" class="btn btn-green">Découvrir la carte</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow">Sélection du chef</span>
            <h2>Nos plats signatures</h2>
            <p>Découvrez quelques créations emblématiques disponibles dès maintenant en salle comme à emporter.</p>
        </div>

        <div class="dishes-grid">
            <?php foreach ($signatures as $plat): ?>
                <article class="dish-card reveal">
                    <div class="dish-media">
                        <img src="<?= e(asset($plat['image'] ?: 'assets/images/plat-risotto.jpg')) ?>" alt="<?= e($plat['nom']) ?>" loading="lazy">
                        <span class="dish-tag">Signature</span>
                    </div>
                    <div class="dish-body">
                        <div class="dish-head">
                            <h3><?= e($plat['nom']) ?></h3>
                            <span class="dish-price"><?= e(formatPrice($plat['prix'])) ?></span>
                        </div>
                        <p class="dish-desc"><?= e($plat['description_courte']) ?></p>
                        <div class="dish-footer">
                            <a href="<?= e(url('plat', ['id' => (int) $plat['id']])) ?>" class="btn btn-outline btn-sm">Voir le détail</a>
                            <form action="<?= e(url('panier-add')) ?>" method="post">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="plat_id" value="<?= (int) $plat['id'] ?>">
                                <input type="hidden" name="quantite" value="1">
                                <button type="submit" class="btn btn-primary btn-sm">Ajouter</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="<?= e(url('menu')) ?>" class="btn btn-green btn-lg">Voir toute la carte</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow">L'expérience Maison Sève</span>
            <h2>Simplicité et élégance à chaque étape</h2>
        </div>
        <div class="pillars-grid">
            <article class="pillar-card reveal">
                <span class="pillar-num">01</span>
                <h3>Réservation instantanée</h3>
                <p>Choisissez votre date, votre créneau et le nombre de convives. Notre système vérifie la disponibilité des tables en temps réel.</p>
            </article>
            <article class="pillar-card reveal">
                <span class="pillar-num">02</span>
                <h3>Commande en ligne fluide</h3>
                <p>Composez votre panier par catégorie, ajustez vos quantités, choisissez retrait ou livraison et suivez l'avancement en direct.</p>
            </article>
            <article class="pillar-card reveal">
                <span class="pillar-num">03</span>
                <h3>Suivi &amp; sérénité</h3>
                <p>Chaque demande génère un numéro de confirmation unique et un e-mail récapitulatif. Modifiez ou annulez facilement si besoin.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="card text-center reveal" style="max-width: 820px; margin: 0 auto; border-top: 4px solid var(--gold);">
            <span class="eyebrow">Au plaisir de vous accueillir</span>
            <h2>Préparez votre prochaine visite</h2>
            <p style="max-width: 540px; margin: 0 auto 1.75rem;">
                Ouvert du mardi au dimanche. Déjeuner de 12h00 à 14h30 et dîner de 19h00 à 22h30 (23h00 vendredi et samedi).
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:1rem; justify-content:center;">
                <a href="<?= e(url('reservation')) ?>" class="btn btn-primary btn-lg">Réserver une table</a>
                <a href="<?= e(url('menu')) ?>" class="btn btn-outline btn-lg">Commander en ligne</a>
            </div>
        </div>
    </div>
</section>
