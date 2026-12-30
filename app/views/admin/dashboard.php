<?php
/**
 * D17 (Benchinech) : Tableau de bord administrateur (ventes, recettes, KPIs, activité récente).
 */
require APP_PATH . '/views/layouts/admin_nav.php';

$maxJour = 1.0;
foreach ($ventesParJour as $v) {
    if ($v['total'] > $maxJour) {
        $maxJour = (float) $v['total'];
    }
}
?>
<div class="container admin-content">
    <div class="kpi-grid">
        <div class="kpi-card terracotta">
            <div class="kpi-label">Recettes encaissées</div>
            <div class="kpi-value"><?= e(formatPrice($kpis['recettes_encaissees'])) ?></div>
            <div class="kpi-sub">Total commandes : <?= e(formatPrice($kpis['ca_commandes'])) ?></div>
        </div>
        <div class="kpi-card green">
            <div class="kpi-label">Commandes</div>
            <div class="kpi-value"><?= (int) $kpis['nb_commandes'] ?></div>
            <div class="kpi-sub"><?= (int) $kpis['commandes_en_cours'] ?> en cours · Jour : <?= e(formatPrice($kpis['ca_jour'])) ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Réservations</div>
            <div class="kpi-value"><?= (int) $kpis['nb_reservations'] ?></div>
            <div class="kpi-sub"><?= (int) $kpis['res_jour'] ?> aujourd'hui · <?= (int) $kpis['couverts_a_venir'] ?> couverts à venir</div>
        </div>
        <div class="kpi-card green">
            <div class="kpi-label">Carte &amp; salle</div>
            <div class="kpi-value"><?= (int) $kpis['nb_plats_dispo'] ?> / <?= (int) $kpis['nb_plats_total'] ?></div>
            <div class="kpi-sub"><?= (int) $kpis['nb_tables'] ?> tables actives · <?= (int) $kpis['nb_clients'] ?> client(s)</div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="card">
            <h2>Ventes des 7 derniers jours</h2>
            <p class="form-hint">Chiffre d'affaires des commandes non annulées.</p>
            <div class="chart-bars" role="img" aria-label="Graphique des ventes sur 7 jours">
                <?php foreach ($ventesParJour as $v): ?>
                    <?php $pct = $maxJour > 0 ? max(4, round(($v['total'] / $maxJour) * 100)) : 4; ?>
                    <div class="chart-col">
                        <span class="chart-val"><?= $v['total'] > 0 ? e(number_format($v['total'], 0, ',', ' ')) . '€' : '0' ?></span>
                        <div class="chart-bar" style="height: <?= $pct ?>%;" title="<?= e($v['label'] . ' : ' . formatPrice($v['total']) . ' (' . $v['nb'] . ' cmd)') ?>"></div>
                        <span class="chart-label"><?= e($v['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <h2>Plats les plus commandés</h2>
            <?php if (empty($topPlats)): ?>
                <p class="form-hint">Aucune vente enregistrée pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($topPlats as $tp): ?>
                    <div class="top-plat-row">
                        <div>
                            <strong><?= e($tp['nom']) ?></strong><br>
                            <small style="color:var(--ink-muted);"><?= (int) $tp['qte_vendue'] ?> vendu(s)</small>
                        </div>
                        <strong style="color:var(--terracotta);"><?= e(formatPrice($tp['ca'])) ?></strong>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="card">
            <div class="admin-toolbar" style="margin-bottom:1rem;">
                <h2 style="margin:0;">Dernières commandes</h2>
                <a href="<?= e(url('admin-commandes')) ?>" class="btn btn-outline btn-sm">Tout gérer</a>
            </div>
            <?php if (empty($dernieresCommandes)): ?>
                <p class="mb-0">Aucune commande récente.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Numéro</th><th>Client</th><th>Total</th><th>Statut</th></tr></thead>
                        <tbody>
                            <?php foreach ($dernieresCommandes as $c): ?>
                                <?php $b = statutCommandeBadge($c['statut']); ?>
                                <tr>
                                    <td><strong><?= e($c['numero_confirmation']) ?></strong></td>
                                    <td><?= e($c['nom_client']) ?></td>
                                    <td><?= e(formatPrice($c['montant_total'])) ?></td>
                                    <td><span class="badge <?= e($b['class']) ?>"><?= e($b['label']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="admin-toolbar" style="margin-bottom:1rem;">
                <h2 style="margin:0;">Prochaines réservations</h2>
                <a href="<?= e(url('admin-reservations')) ?>" class="btn btn-outline btn-sm">Tout gérer</a>
            </div>
            <?php if (empty($prochainesReservations)): ?>
                <p class="mb-0">Aucune réservation à venir.</p>
            <?php else: ?>
                <?php foreach ($prochainesReservations as $r): ?>
                    <div class="top-plat-row">
                        <div>
                            <strong><?= e($r['nom_client']) ?></strong> (<?= (int) $r['nb_personnes'] ?> pers.)<br>
                            <small style="color:var(--ink-muted);"><?= e(formatDate($r['date_reservation']) . ' à ' . formatTime($r['heure_reservation'])) ?></small>
                        </div>
                        <span class="badge badge-green"><?= e($r['table_numero'] ?: 'À placer') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
