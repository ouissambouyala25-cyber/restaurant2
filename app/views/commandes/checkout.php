<?php
/**
 * D14 (Bouyala) : Formulaire de validation de la commande (retrait / livraison, paiement sur place).
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Dernière étape</span>
        <h1>Finaliser ma commande</h1>
        <p>Indiquez vos coordonnées, votre mode de réception et confirmez votre commande.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <div>
                    <strong>Merci de vérifier votre saisie :</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= e(url('commande-submit')) ?>" method="post">
            <?= Csrf::field() ?>
            <div class="checkout-layout">
                <div class="card">
                    <h2>1. Mode de réception</h2>
                    <div class="radio-cards">
                        <label class="radio-card">
                            <input type="radio" name="mode_reception" value="retrait"
                                   <?= ($old['mode_reception'] ?? 'retrait') === 'retrait' ? 'checked' : '' ?>>
                            <span>
                                <strong>Retrait sur place</strong>
                                <small>Offert · <?= e(config('app.address', '')) ?></small>
                            </span>
                        </label>
                        <?php if ($livraisonActive): ?>
                            <label class="radio-card">
                                <input type="radio" name="mode_reception" value="livraison"
                                       <?= ($old['mode_reception'] ?? '') === 'livraison' ? 'checked' : '' ?>>
                                <span>
                                    <strong>Livraison à domicile</strong>
                                    <small>+ <?= e(formatPrice($fraisLivraison)) ?> · Zone urbaine</small>
                                </span>
                            </label>
                        <?php endif; ?>
                    </div>

                    <h2 class="mt-3">2. Vos coordonnées</h2>
                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="nom_client" class="form-label">Nom complet <span class="req">*</span></label>
                            <input type="text" id="nom_client" name="nom_client" class="form-control" required
                                   value="<?= e($old['nom_client'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="email_client" class="form-label">Adresse e-mail <span class="req">*</span></label>
                            <input type="email" id="email_client" name="email_client" class="form-control" required
                                   value="<?= e($old['email_client'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="telephone_client" class="form-label">Téléphone <span class="req">*</span></label>
                            <input type="tel" id="telephone_client" name="telephone_client" class="form-control" required
                                   value="<?= e($old['telephone_client'] ?? '') ?>">
                        </div>
                        <div class="form-group full" id="adresse-livraison-group" style="display:none;">
                            <label for="adresse_livraison" class="form-label">Adresse de livraison <span class="req">*</span></label>
                            <input type="text" id="adresse_livraison" name="adresse_livraison" class="form-control"
                                   value="<?= e($old['adresse_livraison'] ?? '') ?>" placeholder="Numéro, rue, code postal, ville">
                        </div>
                        <div class="form-group">
                            <label for="heure_souhaitee" class="form-label">Heure souhaitée (optionnel)</label>
                            <input type="time" id="heure_souhaitee" name="heure_souhaitee" class="form-control"
                                   value="<?= e($old['heure_souhaitee'] ?? '') ?>">
                        </div>
                        <div class="form-group full">
                            <label for="commentaire" class="form-label">Remarque pour la cuisine (allergies, couverts…)</label>
                            <textarea id="commentaire" name="commentaire" class="form-control" maxlength="500"><?= e($old['commentaire'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <h2 class="mt-3">3. Mode de paiement</h2>
                    <div class="radio-cards" style="grid-template-columns: 1fr;">
                        <label class="radio-card">
                            <input type="radio" name="mode_paiement" value="sur_place" checked>
                            <span>
                                <strong>Paiement sur place / à la réception</strong>
                                <small>Espèces ou carte bancaire directement lors du retrait ou de la livraison. Le paiement en ligne sera ajouté ultérieurement.</small>
                            </span>
                        </label>
                    </div>
                </div>

                <aside class="summary-box">
                    <h2 style="font-size: 1.45rem;">Votre commande</h2>
                    <?php foreach ($items as $item): ?>
                        <div class="summary-row">
                            <span><?= (int) $item['quantite'] ?> &times; <?= e($item['plat']['nom']) ?></span>
                            <strong><?= e(formatPrice($item['sous_total'])) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-row" style="border-top: 1px solid var(--border); margin-top: 0.5rem; padding-top: 0.75rem;">
                        <span>Sous-total</span>
                        <strong><?= e(formatPrice($sousTotal)) ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Frais de livraison</span>
                        <strong id="checkout-frais">Offert</strong>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total à payer</span>
                        <span id="checkout-total"
                              data-sous-total="<?= e((string) $sousTotal) ?>"
                              data-frais-config="<?= e((string) $fraisLivraison) ?>">
                            <?= e(formatPrice($sousTotal)) ?>
                        </span>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg mt-3">Confirmer la commande</button>
                    <a href="<?= e(url('panier')) ?>" class="btn btn-ghost btn-block btn-sm mt-1">Modifier mon panier</a>
                </aside>
            </div>
        </form>
    </div>
</section>
