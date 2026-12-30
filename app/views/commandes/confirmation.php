<?php
/**
 * D14 (Bouyala) : Récapitulatif et numéro de confirmation de commande.
 */
$badge = statutCommandeBadge($commande['statut']);
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Merci pour votre confiance</span>
        <h1>Commande enregistrée</h1>
        <p>Conservez votre numéro de commande pour suivre sa préparation en temps réel.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="recap-box">
            <div class="text-center">
                <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
                <div class="mt-2">Votre numéro de confirmation</div>
                <div class="confirmation-code"><?= e($commande['numero_confirmation']) ?></div>
                <p class="form-hint">Un e-mail récapitulatif a été généré pour <strong><?= e($commande['email_client']) ?></strong>.</p>
            </div>

            <div class="recap-details">
                <div class="recap-item">
                    <span>Client</span>
                    <strong><?= e($commande['nom_client']) ?></strong>
                </div>
                <div class="recap-item">
                    <span>Mode de réception</span>
                    <strong><?= $commande['mode_reception'] === 'livraison' ? 'Livraison à domicile' : 'Retrait sur place' ?></strong>
                </div>
                <div class="recap-item">
                    <span>Paiement</span>
                    <strong>Sur place / à la réception</strong>
                </div>
                <div class="recap-item">
                    <span>Date de commande</span>
                    <strong><?= e(formatDateTime($commande['cree_le'])) ?></strong>
                </div>
                <?php if (!empty($commande['adresse_livraison'])): ?>
                    <div class="recap-item" style="grid-column: 1 / -1;">
                        <span>Adresse de livraison</span>
                        <strong><?= e($commande['adresse_livraison']) ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Plat</th>
                            <th>Qté</th>
                            <th>Prix unit.</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $ligne): ?>
                            <tr>
                                <td><?= e($ligne['nom_plat_snapshot']) ?></td>
                                <td><?= (int) $ligne['quantite'] ?></td>
                                <td><?= e(formatPrice($ligne['prix_unitaire'])) ?></td>
                                <td><strong><?= e(formatPrice($ligne['sous_total'])) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ((float) $commande['frais_livraison'] > 0): ?>
                            <tr>
                                <td colspan="3">Frais de livraison</td>
                                <td><?= e(formatPrice($commande['frais_livraison'])) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="3"><strong>Total à payer</strong></td>
                            <td><strong style="color: var(--terracotta); font-size: 1.1rem;"><?= e(formatPrice($commande['montant_total'])) ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:0.75rem; justify-content:center; margin-top:2rem;">
                <a href="<?= e(url('suivi-commande', ['numero' => $commande['numero_confirmation'], 'email' => $commande['email_client']])) ?>" class="btn btn-green">Suivre ma commande</a>
                <a href="<?= e(url('menu')) ?>" class="btn btn-outline">Retour à la carte</a>
            </div>
        </div>
    </div>
</section>
