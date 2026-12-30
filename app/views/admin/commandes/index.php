<?php
/**
 * D15 (Benchinech) : Gestion administrateur des commandes et de leurs statuts / paiements.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
?>
<div class="container admin-content">
    <div class="admin-toolbar">
        <form action="index.php" method="get" class="filter-form">
            <input type="hidden" name="page" value="admin-commandes">
            <select name="statut" class="form-control">
                <?php foreach ([
                    'toutes' => 'Tous les statuts',
                    'nouvelle' => 'Nouvelle',
                    'en_preparation' => 'En préparation',
                    'prete' => 'Prête',
                    'en_livraison' => 'En livraison',
                    'terminee' => 'Terminée',
                    'annulee' => 'Annulée',
                ] as $k => $v): ?>
                    <option value="<?= $k ?>" <?= $statut === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="q" class="form-control" placeholder="N°, nom ou e-mail…" value="<?= e($recherche) ?>">
            <button type="submit" class="btn btn-green btn-sm">Filtrer</button>
            <a href="<?= e(url('admin-commandes')) ?>" class="btn btn-ghost btn-sm">Réinitialiser</a>
        </form>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Commande</th>
                    <th>Client &amp; Réception</th>
                    <th>Articles</th>
                    <th>Montant</th>
                    <th>Statut &amp; Paiement</th>
                    <th>Mettre à jour</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($commandes)): ?>
                    <tr><td colspan="6" class="text-center">Aucune commande enregistrée.</td></tr>
                <?php else: ?>
                    <?php foreach ($commandes as $c): ?>
                        <?php $b = statutCommandeBadge($c['statut']); ?>
                        <tr>
                            <td>
                                <strong><?= e($c['numero_confirmation']) ?></strong><br>
                                <small style="color:var(--ink-muted);"><?= e(formatDateTime($c['cree_le'])) ?></small>
                            </td>
                            <td>
                                <strong><?= e($c['nom_client']) ?></strong><br>
                                <small style="color:var(--ink-muted);">
                                    <?= $c['mode_reception'] === 'livraison' ? 'Livraison : ' . e($c['adresse_livraison']) : 'Retrait sur place' ?>
                                    · <?= e($c['telephone_client']) ?>
                                </small>
                            </td>
                            <td>
                                <?php foreach ($c['lignes'] as $l): ?>
                                    <div style="font-size:0.84rem;"><?= (int) $l['quantite'] ?> &times; <?= e($l['nom_plat_snapshot']) ?></div>
                                <?php endforeach; ?>
                            </td>
                            <td><strong><?= e(formatPrice($c['montant_total'])) ?></strong></td>
                            <td>
                                <span class="badge <?= e($b['class']) ?>"><?= e($b['label']) ?></span><br>
                                <span class="badge <?= $c['statut_paiement'] === 'paye' ? 'badge-green' : ($c['statut_paiement'] === 'annule' ? 'badge-muted' : 'badge-gold') ?>" style="margin-top:0.25rem;">
                                    Paiement : <?= e($c['statut_paiement'] === 'paye' ? 'Payé' : ($c['statut_paiement'] === 'annule' ? 'Annulé' : 'En attente')) ?>
                                </span>
                            </td>
                            <td>
                                <form action="<?= e(url('admin-commande-statut')) ?>" method="post" class="inline-form">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <select name="statut" class="form-control" aria-label="Statut de la commande">
                                        <?php foreach ([
                                            'nouvelle' => 'Nouvelle',
                                            'en_preparation' => 'En préparation',
                                            'prete' => 'Prête',
                                            'en_livraison' => 'En livraison',
                                            'terminee' => 'Terminée',
                                            'annulee' => 'Annulée',
                                        ] as $k => $v): ?>
                                            <option value="<?= $k ?>" <?= $c['statut'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="statut_paiement" class="form-control" aria-label="Statut du paiement">
                                        <option value="en_attente" <?= $c['statut_paiement'] === 'en_attente' ? 'selected' : '' ?>>Non payé</option>
                                        <option value="paye" <?= $c['statut_paiement'] === 'paye' ? 'selected' : '' ?>>Payé</option>
                                        <option value="annule" <?= $c['statut_paiement'] === 'annule' ? 'selected' : '' ?>>Annulé</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">OK</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
