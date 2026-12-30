<?php
/**
 * D06 (Bouyala) : Interface visuelle d'administration des tables du restaurant.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
$actives = count(array_filter($tables, static fn (array $t): bool => $t['statut'] === 'active'));
?>
<div class="container admin-content">
    <div class="admin-toolbar">
        <div>
            <h2 style="margin:0;">Plan des tables du restaurant</h2>
            <p class="form-hint mb-0"><?= $actives ?> table(s) active(s) · Capacité totale disponible : <strong><?= (int) $capaciteTotale ?> couverts</strong></p>
        </div>
        <a href="<?= e(url('admin-table-new')) ?>" class="btn btn-primary">+ Ajouter une table</a>
    </div>

    <?php if (empty($tables)): ?>
        <div class="empty-state">
            <h3>Aucune table enregistrée</h3>
            <p>Ajoutez votre première table pour activer la réservation en ligne.</p>
        </div>
    <?php else: ?>
        <div class="tables-grid">
            <?php foreach ($tables as $t): ?>
                <article class="table-card <?= $t['statut'] === 'maintenance' ? 'maintenance' : '' ?>">
                    <div class="table-card-top">
                        <span class="table-num"><?= e($t['numero']) ?></span>
                        <span class="badge <?= $t['statut'] === 'active' ? 'badge-green' : 'badge-muted' ?>">
                            <?= $t['statut'] === 'active' ? 'Active' : 'Maintenance' ?>
                        </span>
                    </div>
                    <div>
                        <h3 style="margin-bottom:0.25rem;"><?= e($t['nom']) ?></h3>
                        <div class="table-meta">
                            <span><strong><?= (int) $t['capacite'] ?></strong> pers. max</span>
                            <span>· Zone : <strong><?= e(ucfirst($t['zone'])) ?></strong></span>
                        </div>
                        <?php if (!empty($t['description'])): ?>
                            <p style="font-size:0.86rem; margin:0.5rem 0 0;"><?= e($t['description']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="table-actions">
                        <a href="<?= e(url('admin-table-edit', ['id' => (int) $t['id']])) ?>" class="btn btn-outline btn-sm">Modifier</a>
                        <form action="<?= e(url('admin-table-delete')) ?>" method="post"
                              data-confirm="Supprimer la table <?= e($t['numero']) ?> ?">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
