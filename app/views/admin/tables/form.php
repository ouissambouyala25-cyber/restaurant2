<?php
/**
 * D06 (Bouyala) : Formulaire d'ajout / édition d'une table du restaurant.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
$actionUrl = $isEdit ? url('admin-table-update') : url('admin-table-store');
?>
<div class="container admin-content">
    <nav class="breadcrumb">
        <a href="<?= e(url('admin-tables')) ?>">&larr; Retour aux tables</a>
    </nav>

    <div class="card" style="max-width: 680px;">
        <h2><?= $isEdit ? 'Modifier la table' : 'Ajouter une nouvelle table' ?></h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e($actionUrl) ?>" method="post">
            <?= Csrf::field() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int) $table['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="numero" class="form-label">Numéro / Code <span class="req">*</span></label>
                    <input type="text" id="numero" name="numero" class="form-control" required maxlength="20"
                           value="<?= e($table['numero'] ?? '') ?>" placeholder="Ex : T09">
                </div>
                <div class="form-group">
                    <label for="capacite" class="form-label">Capacité (personnes) <span class="req">*</span></label>
                    <input type="number" id="capacite" name="capacite" class="form-control" required min="1" max="20"
                           value="<?= (int) ($table['capacite'] ?? 4) ?>">
                </div>
                <div class="form-group full">
                    <label for="nom" class="form-label">Nom de la table <span class="req">*</span></label>
                    <input type="text" id="nom" name="nom" class="form-control" required maxlength="80"
                           value="<?= e($table['nom'] ?? '') ?>" placeholder="Ex : Table Verrière">
                </div>
                <div class="form-group">
                    <label for="zone" class="form-label">Zone</label>
                    <select id="zone" name="zone" class="form-control">
                        <?php foreach (['salle' => 'Salle principale', 'terrasse' => 'Terrasse', 'salon' => 'Salon privé'] as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= ($table['zone'] ?? 'salle') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="statut" class="form-label">Statut</label>
                    <select id="statut" name="statut" class="form-control">
                        <option value="active" <?= ($table['statut'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (réservable)</option>
                        <option value="maintenance" <?= ($table['statut'] ?? '') === 'maintenance' ? 'selected' : '' ?>>En maintenance</option>
                    </select>
                </div>
                <div class="form-group full">
                    <label for="description" class="form-label">Description (optionnel)</label>
                    <input type="text" id="description" name="description" class="form-control" maxlength="255"
                           value="<?= e($table['description'] ?? '') ?>">
                </div>
            </div>

            <div class="mt-3" style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Mettre à jour' : 'Ajouter la table' ?></button>
                <a href="<?= e(url('admin-tables')) ?>" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
