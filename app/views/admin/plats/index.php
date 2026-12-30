<?php
/**
 * D04 (Benchinech) : Interface admin de gestion du menu, des plats et des catégories.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
?>
<div class="container admin-content">
    <div class="admin-toolbar">
        <form action="index.php" method="get" class="filter-form">
            <input type="hidden" name="page" value="admin-plats">
            <select name="categorie_id" class="form-control">
                <option value="0">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $catFilter === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="q" class="form-control" placeholder="Nom du plat…" value="<?= e($recherche) ?>">
            <button type="submit" class="btn btn-green btn-sm">Filtrer</button>
        </form>
        <a href="<?= e(url('admin-plat-new')) ?>" class="btn btn-primary">+ Ajouter un plat</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Plat</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Disponibilité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($plats)): ?>
                    <tr><td colspan="6" class="text-center">Aucun plat trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($plats as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= e(asset($p['image'] ?: 'assets/images/plat-risotto.jpg')) ?>" alt="" class="dish-thumb">
                            </td>
                            <td>
                                <strong><?= e($p['nom']) ?></strong>
                                <?php if (!empty($p['est_signature'])): ?>
                                    <span class="badge badge-gold">Signature</span>
                                <?php endif; ?>
                                <br><small style="color:var(--ink-muted);"><?= e($p['description_courte']) ?></small>
                            </td>
                            <td><?= e($p['categorie_nom']) ?></td>
                            <td><strong><?= e(formatPrice($p['prix'])) ?></strong></td>
                            <td>
                                <form action="<?= e(url('admin-plat-toggle')) ?>" method="post">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                    <button type="submit" class="badge <?= !empty($p['disponible']) ? 'badge-green' : 'badge-muted' ?>" style="border:none; cursor:pointer;">
                                        <?= !empty($p['disponible']) ? 'Disponible' : 'Indisponible' ?>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="inline-actions">
                                    <a href="<?= e(url('admin-plat-edit', ['id' => (int) $p['id']])) ?>" class="btn btn-outline btn-sm">Modifier</a>
                                    <form action="<?= e(url('admin-plat-delete')) ?>" method="post"
                                          data-confirm="Supprimer définitivement le plat « <?= e($p['nom']) ?> » ?">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="category-manager-grid">
        <div class="card">
            <h2>Catégories de la carte</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Ordre</th><th>Nom</th><th>Plats</th><th>Statut</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= (int) $cat['ordre'] ?></td>
                                <td><strong><?= e($cat['nom']) ?></strong></td>
                                <td><?= (int) $cat['nb_plats'] ?></td>
                                <td><span class="badge <?= !empty($cat['active']) ? 'badge-green' : 'badge-muted' ?>"><?= !empty($cat['active']) ? 'Active' : 'Masquée' ?></span></td>
                                <td>
                                    <form action="<?= e(url('admin-categorie-delete')) ?>" method="post"
                                          data-confirm="Supprimer la catégorie « <?= e($cat['nom']) ?> » ?">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                                        <button type="submit" class="btn btn-ghost btn-sm" <?= (int) $cat['nb_plats'] > 0 ? 'disabled title="Retirez d\'abord ses plats"' : '' ?>>Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>Nouvelle catégorie</h2>
            <form action="<?= e(url('admin-categorie-store')) ?>" method="post">
                <?= Csrf::field() ?>
                <div class="form-group">
                    <label for="cat_nom" class="form-label">Nom <span class="req">*</span></label>
                    <input type="text" id="cat_nom" name="nom" class="form-control" required maxlength="80" placeholder="Ex : Vins & Accords">
                </div>
                <div class="form-group">
                    <label for="cat_desc" class="form-label">Description</label>
                    <input type="text" id="cat_desc" name="description" class="form-control" maxlength="255">
                </div>
                <div class="form-group">
                    <label for="cat_ordre" class="form-label">Ordre d'affichage</label>
                    <input type="number" id="cat_ordre" name="ordre" class="form-control" value="5" min="0" max="99">
                </div>
                <div class="form-group">
                    <label class="checkbox-row">
                        <input type="checkbox" name="active" value="1" checked>
                        <span>Catégorie active sur le site</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-green">Créer la catégorie</button>
            </form>
        </div>
    </div>
</div>
