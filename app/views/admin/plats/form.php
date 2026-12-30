<?php
/**
 * D04 (Benchinech) : Formulaire d'ajout / édition d'un plat en administration.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
$actionUrl = $isEdit ? url('admin-plat-update') : url('admin-plat-store');
?>
<div class="container admin-content">
    <nav class="breadcrumb">
        <a href="<?= e(url('admin-plats')) ?>">&larr; Retour à la liste des plats</a>
    </nav>

    <div class="card" style="max-width: 820px;">
        <h2><?= $isEdit ? 'Modifier le plat' : 'Ajouter un nouveau plat' ?></h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e($actionUrl) ?>" method="post" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int) $plat['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="nom" class="form-label">Nom du plat <span class="req">*</span></label>
                    <input type="text" id="nom" name="nom" class="form-control" required maxlength="120" value="<?= e($plat['nom'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="categorie_id" class="form-label">Catégorie <span class="req">*</span></label>
                    <select id="categorie_id" name="categorie_id" class="form-control" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) ($plat['categorie_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="prix" class="form-label">Prix (€) <span class="req">*</span></label>
                    <input type="text" id="prix" name="prix" class="form-control" required value="<?= e($plat['prix'] ?? '') ?>" placeholder="Ex : 24.50">
                </div>
                <div class="form-group">
                    <label for="allergenes" class="form-label">Allergènes (optionnel)</label>
                    <input type="text" id="allergenes" name="allergenes" class="form-control" value="<?= e($plat['allergenes'] ?? '') ?>" placeholder="Ex : Lait, gluten">
                </div>
                <div class="form-group full">
                    <label for="description_courte" class="form-label">Description courte (carte) <span class="req">*</span></label>
                    <input type="text" id="description_courte" name="description_courte" class="form-control" required maxlength="220" value="<?= e($plat['description_courte'] ?? '') ?>">
                </div>
                <div class="form-group full">
                    <label for="description" class="form-label">Description détaillée <span class="req">*</span></label>
                    <textarea id="description" name="description" class="form-control" required rows="4"><?= e($plat['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="image_file" class="form-label">Téléverser une photo (JPG, PNG, WEBP — max 3 Mo)</label>
                    <input type="file" id="image_file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="form-group">
                    <label for="image_path" class="form-label">Ou chemin d'image local existant</label>
                    <input type="text" id="image_path" name="image_path" class="form-control"
                           value="<?= e($plat['image'] ?? '') ?>" placeholder="assets/images/plat-bar.jpg">
                </div>
                <div class="form-group">
                    <label class="checkbox-row">
                        <input type="checkbox" name="disponible" value="1" <?= !empty($plat['disponible']) ? 'checked' : '' ?>>
                        <span>Plat disponible à la vente</span>
                    </label>
                </div>
                <div class="form-group">
                    <label class="checkbox-row">
                        <input type="checkbox" name="est_signature" value="1" <?= !empty($plat['est_signature']) ? 'checked' : '' ?>>
                        <span>Mettre en avant (Plat Signature)</span>
                    </label>
                </div>
            </div>

            <div class="mt-3" style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary btn-lg"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le plat' ?></button>
                <a href="<?= e(url('admin-plats')) ?>" class="btn btn-outline btn-lg">Annuler</a>
            </div>
        </form>
    </div>
</div>
