<?php
/**
 * D16 (Bouyala) : Modification du profil client et du mot de passe.
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Paramètres du compte</span>
        <h1>Modifier mon profil</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="profile-grid">
            <div class="card">
                <h2>Informations personnelles</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form action="<?= e(url('profil-update')) ?>" method="post">
                    <?= Csrf::field() ?>
                    <div class="form-group">
                        <label for="prenom" class="form-label">Prénom <span class="req">*</span></label>
                        <input type="text" id="prenom" name="prenom" class="form-control" required value="<?= e($user['prenom'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="nom" class="form-label">Nom <span class="req">*</span></label>
                        <input type="text" id="nom" name="nom" class="form-control" required value="<?= e($user['nom'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" required value="<?= e($user['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" class="form-control" value="<?= e($user['telephone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="adresse" class="form-label">Adresse de livraison</label>
                        <input type="text" id="adresse" name="adresse" class="form-control" value="<?= e($user['adresse'] ?? '') ?>">
                    </div>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <a href="<?= e(url('profil')) ?>" class="btn btn-outline">Annuler</a>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2>Changer mon mot de passe</h2>
                <form action="<?= e(url('profil-password')) ?>" method="post">
                    <?= Csrf::field() ?>
                    <div class="form-group">
                        <label for="mot_de_passe_actuel" class="form-label">Mot de passe actuel <span class="req">*</span></label>
                        <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="nouveau_mot_de_passe" class="form-label">Nouveau mot de passe <span class="req">*</span></label>
                        <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" class="form-control" required minlength="8">
                    </div>
                    <div class="form-group">
                        <label for="confirm_mot_de_passe" class="form-label">Confirmer le nouveau mot de passe <span class="req">*</span></label>
                        <input type="password" id="confirm_mot_de_passe" name="confirm_mot_de_passe" class="form-control" required minlength="8">
                    </div>
                    <button type="submit" class="btn btn-green">Mettre à jour le mot de passe</button>
                </form>
            </div>
        </div>
    </div>
</section>
