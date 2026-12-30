<?php
/**
 * D08 (Benchinech) : Interface admin de gestion des horaires d'ouverture et créneaux.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
?>
<div class="container admin-content">
    <div class="card mb-3">
        <h2>Horaires d'ouverture hebdomadaires</h2>
        <p class="form-hint">Ces horaires filtrent automatiquement les créneaux proposés lors de la réservation en ligne.</p>
        <form action="<?= e(url('admin-horaires-update')) ?>" method="post">
            <?= Csrf::field() ?>
            <div class="horaires-list">
                <?php foreach ($horaires as $h): ?>
                    <?php $j = (int) $h['jour_semaine']; ?>
                    <div class="horaire-row">
                        <div class="horaire-jour"><?= e(nomJour($j)) ?></div>
                        <label class="checkbox-row">
                            <input type="checkbox" name="horaires[<?= $j ?>][est_ferme]" value="1" <?= !empty($h['est_ferme']) ? 'checked' : '' ?>>
                            <span>Fermé</span>
                        </label>
                        <div class="horaire-range">
                            <span class="horaire-range-label">Midi</span>
                            <input type="time" name="horaires[<?= $j ?>][midi_ouverture]" class="form-control" value="<?= e($h['midi_ouverture'] ? substr($h['midi_ouverture'], 0, 5) : '') ?>">
                            <span>–</span>
                            <input type="time" name="horaires[<?= $j ?>][midi_fermeture]" class="form-control" value="<?= e($h['midi_fermeture'] ? substr($h['midi_fermeture'], 0, 5) : '') ?>">
                        </div>
                        <div class="horaire-range">
                            <span class="horaire-range-label">Soir</span>
                            <input type="time" name="horaires[<?= $j ?>][soir_ouverture]" class="form-control" value="<?= e($h['soir_ouverture'] ? substr($h['soir_ouverture'], 0, 5) : '') ?>">
                            <span>–</span>
                            <input type="time" name="horaires[<?= $j ?>][soir_fermeture]" class="form-control" value="<?= e($h['soir_fermeture'] ? substr($h['soir_fermeture'], 0, 5) : '') ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Enregistrer les horaires</button>
        </form>
    </div>

    <div class="card">
        <div class="admin-toolbar">
            <div>
                <h2 style="margin:0;">Créneaux de réservation</h2>
                <p class="form-hint mb-0">Activez, désactivez ou ajoutez des heures proposées à vos clients.</p>
            </div>
            <a href="<?= e(url('admin-creneau-new')) ?>" class="btn btn-green">+ Ajouter un créneau</a>
        </div>

        <div class="creneaux-grid">
            <?php foreach ($creneaux as $c): ?>
                <div class="creneau-card <?= empty($c['actif']) ? 'inactif' : '' ?>">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="badge <?= $c['service'] === 'midi' ? 'badge-gold' : 'badge-dark' ?>"><?= e(ucfirst($c['service'])) ?></span>
                        <span class="badge <?= !empty($c['actif']) ? 'badge-green' : 'badge-muted' ?>"><?= !empty($c['actif']) ? 'Actif' : 'Inactif' ?></span>
                    </div>
                    <div class="creneau-heure"><?= e(formatTime($c['heure'])) ?></div>
                    <div class="creneau-actions">
                        <form action="<?= e(url('admin-creneau-toggle')) ?>" method="post">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit" class="btn btn-outline btn-sm"><?= !empty($c['actif']) ? 'Désactiver' : 'Activer' ?></button>
                        </form>
                        <form action="<?= e(url('admin-creneau-delete')) ?>" method="post"
                              data-confirm="Supprimer ce créneau ?">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">&times;</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
