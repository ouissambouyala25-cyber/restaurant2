<?php
/**
 * D13 (Benchinech) : Vue du panier de commande avec calcul automatique des totaux.
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Votre sélection</span>
        <h1>Mon Panier</h1>
        <p>Ajustez vos quantités, retirez des articles ou passez à la validation de votre commande.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <h3>Votre panier est actuellement vide</h3>
                <p>Explorez notre carte et ajoutez des entrées, plats, desserts ou boissons préparés maison.</p>
                <a href="<?= e(url('menu')) ?>" class="btn btn-primary btn-lg mt-2">Découvrir la carte</a>
            </div>
        <?php else: ?>
            <div class="checkout-layout">
                <div class="card">
                    <form action="<?= e(url('panier-update')) ?>" method="post" id="panier-form">
                        <?= Csrf::field() ?>
                        <?php foreach ($items as $item): ?>
                            <?php $plat = $item['plat']; ?>
                            <div class="cart-item" data-cart-row data-unit-price="<?= e((string) $item['prix']) ?>">
                                <img src="<?= e(asset($plat['image'] ?: 'assets/images/plat-risotto.jpg')) ?>" alt="<?= e($plat['nom']) ?>">
                                <div>
                                    <div class="cart-item-title">
                                        <a href="<?= e(url('plat', ['id' => (int) $plat['id']])) ?>"><?= e($plat['nom']) ?></a>
                                    </div>
                                    <div class="cart-item-price"><?= e(formatPrice($item['prix'])) ?> / unité</div>
                                </div>

                                <div class="qty-stepper" aria-label="Quantité pour <?= e($plat['nom']) ?>">
                                    <button type="button" data-qty-minus aria-label="Diminuer">&minus;</button>
                                    <input type="number" name="quantites[<?= (int) $plat['id'] ?>]"
                                           value="<?= (int) $item['quantite'] ?>" min="0" max="30" data-qty-input>
                                    <button type="button" data-qty-plus aria-label="Augmenter">+</button>
                                </div>

                                <div class="cart-line-total" data-line-total>
                                    <?= e(formatPrice($item['sous_total'])) ?>
                                </div>

                                <button type="submit" form="remove-<?= (int) $plat['id'] ?>" class="btn btn-ghost btn-sm" title="Supprimer">
                                    &times;
                                </button>
                            </div>
                        <?php endforeach; ?>

                        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:0.75rem; margin-top:1.5rem;">
                            <a href="<?= e(url('menu')) ?>" class="btn btn-outline btn-sm">&larr; Continuer mes achats</a>
                            <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
                                <button type="submit" class="btn btn-green btn-sm">Mettre à jour les quantités</button>
                                <button type="submit" form="clear-cart-form" class="btn btn-ghost btn-sm">Vider le panier</button>
                            </div>
                        </div>
                    </form>

                    <?php foreach ($items as $item): ?>
                        <form id="remove-<?= (int) $item['plat']['id'] ?>" action="<?= e(url('panier-remove')) ?>" method="post" style="display:none;">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="plat_id" value="<?= (int) $item['plat']['id'] ?>">
                        </form>
                    <?php endforeach; ?>
                    <form id="clear-cart-form" action="<?= e(url('panier-clear')) ?>" method="post" data-confirm="Voulez-vous vraiment vider votre panier ?" style="display:none;">
                        <?= Csrf::field() ?>
                    </form>
                </div>

                <aside class="summary-box">
                    <h2 style="font-size: 1.45rem;">Récapitulatif</h2>
                    <div class="summary-row">
                        <span>Articles</span>
                        <strong><?= (int) $nbArticles ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Sous-total</span>
                        <strong data-cart-subtotal><?= e(formatPrice($sousTotal)) ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Retrait sur place</span>
                        <span>Offert</span>
                    </div>
                    <?php if ($livraisonActive): ?>
                        <div class="summary-row">
                            <span>Livraison (au choix)</span>
                            <span>+ <?= e(formatPrice($fraisLivraison)) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row summary-total">
                        <span>À payer</span>
                        <span data-cart-subtotal><?= e(formatPrice($sousTotal)) ?></span>
                    </div>
                    <p class="form-hint mt-2">Paiement sur place ou à la réception de votre commande.</p>
                    <a href="<?= e(url('commande')) ?>" class="btn btn-primary btn-block btn-lg mt-2">Valider ma commande</a>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
