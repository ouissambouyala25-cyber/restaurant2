<?php
/**
 * D08 (Benchinech) : Formulaire d'ajout d'un créneau de réservation.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
?>
<div class="container admin-content">
    <nav class="breadcrumb">
        <a href="<?= e(url('admin-horaires')) ?>">&larr; Retour aux horaires et créneaux</a>
    </nav>

    <div class="card" style="max-width: 520px;">
        <h2>Ajouter un créneau</h2>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e(url('admin-creneau-store')) ?>" method="post">
            <?= Csrf::field() ?>
            <div class="form-group">
                <label for="service" class="form-label">Service <span class="req">*</span></label>
                <select id="service" name="service" class="form-control">
                    <option value="midi" <?= ($creneau['service'] ?? '') === 'midi' ? 'selected' : '' ?>>Midi</option>
                    <option value="soir" <?= ($creneau['service'] ?? 'soir') === 'soir' ? 'selected' : '' ?>>Soir</option>
                </select>
            </div>
            <div class="form-group">
                <label for="heure" class="form-label">Heure <span class="req">*</span></label>
                <input type="time" id="heure" name="heure" class="form-control" required value="<?= e($creneau['heure'] ?? '19:00') ?>">
            </div>
            <div class="form-group">
                <label class="checkbox-row">
                    <input type="checkbox" name="actif" value="1" <?= !empty($creneau['actif']) ? 'checked' : '' ?>>
                    <span>Activer immédiatement ce créneau</span>
                </label>
            </div>
            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn btn-primary">Ajouter</button>
                <a href="<?= e(url('admin-horaires')) ?>" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
