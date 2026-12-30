<?php
/**
 * D15 (Benchinech) : Page de suivi du statut d'une commande client.
 */
$etapes = [
    'nouvelle'       => 'Reçue',
    'en_preparation' => 'En préparation',
    'prete'          => $commande && $commande['mode_reception'] === 'livraison' ? 'En livraison' : 'Prête',
    'terminee'       => 'Terminée',
];
$ordreStatut = [
    'nouvelle'       => 1,
    'en_preparation' => 2,
    'prete'          => 3,
    'en_livraison'   => 3,
    'terminee'       => 4,
    'annulee'        => 0,
];
$niveauActuel = $commande ? ($ordreStatut[$commande['statut']] ?? 1) : 0;
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Confirmation &amp; suivi</span>
        <h1>Suivre ma commande</h1>
        <p>Saisissez votre numéro de commande pour connaître son avancement en cuisine.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card card-narrow" style="max-width: 680px;">
            <form action="index.php" method="get" class="form-grid" style="align-items:end;">
                <input type="hidden" name="page" value="suivi-commande">
                <div class="form-group mb-0">
                    <label for="numero" class="form-label">Numéro de commande</label>
                    <input type="text" id="numero" name="numero" class="form-control" required
                           value="<?= e($numero) ?>" placeholder="Ex : CMD-20261230-A1B2C3">
                </div>
                <div class="form-group mb-0">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?= e($email) ?>" placeholder="vous@exemple.fr">
                </div>
                <div class="form-group full mb-0">
                    <button type="submit" class="btn btn-green btn-block">Rechercher ma commande</button>
                </div>
            </form>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-error mt-3" style="max-width: 680px; margin-left: auto; margin-right: auto;">
                <span><?= e($erreur) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($commande): ?>
            <?php $badge = statutCommandeBadge($commande['statut']); ?>
            <div class="recap-box mt-4">
                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:1rem;">
                    <div>
                        <span class="form-hint">Commande</span>
                        <h2 style="margin:0;"><?= e($commande['numero_confirmation']) ?></h2>
                    </div>
                    <span class="badge <?= e($badge['class']) ?>" style="font-size: 0.9rem; padding: 0.45rem 1rem;"><?= e($badge['label']) ?></span>
                </div>

                <?php if ($commande['statut'] === 'annulee'): ?>
                    <div class="alert alert-error mt-3"><span>Cette commande a été annulée.</span></div>
                <?php else: ?>
                    <div class="status-timeline" aria-label="Progression de la commande">
                        <?php $idx = 1; foreach ($etapes as $key => $label): ?>
                            <?php
                                $cls = '';
                                if ($idx < $niveauActuel || ($idx === 4 && $niveauActuel === 4)) {
                                    $cls = 'done';
                                } elseif ($idx === $niveauActuel) {
                                    $cls = 'current';
                                }
                            ?>
                            <div class="timeline-step <?= $cls ?>">
                                <div class="step-dot"><?= $cls === 'done' ? '&#10003;' : $idx ?></div>
                                <div><?= e($label) ?></div>
                            </div>
                        <?php $idx++; endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="recap-details">
                    <div class="recap-item">
                        <span>Client</span>
                        <strong><?= e($commande['nom_client']) ?></strong>
                    </div>
                    <div class="recap-item">
                        <span>Réception</span>
                        <strong><?= $commande['mode_reception'] === 'livraison' ? 'Livraison' : 'Retrait sur place' ?></strong>
                    </div>
                    <div class="recap-item">
                        <span>Paiement</span>
                        <strong><?= $commande['statut_paiement'] === 'paye' ? 'Payé' : 'En attente (sur place)' ?></strong>
                    </div>
                    <div class="recap-item">
                        <span>Total</span>
                        <strong><?= e(formatPrice($commande['montant_total'])) ?></strong>
                    </div>
                </div>

                <?php if (!empty($lignes)): ?>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr><th>Article</th><th>Quantité</th><th>Sous-total</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lignes as $l): ?>
                                    <tr>
                                        <td><?= e($l['nom_plat_snapshot']) ?></td>
                                        <td><?= (int) $l['quantite'] ?></td>
                                        <td><?= e(formatPrice($l['sous_total'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
