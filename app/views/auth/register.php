<?php
/**
 * D03 (Bouyala) : Vue d'inscription client.
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Rejoindre Maison Sève</span>
        <h1>Créer un compte</h1>
        <p>Simplifiez vos prochaines réservations et suivez toutes vos commandes au même endroit.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card card-narrow" style="max-width: 680px;">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <div>
                        <strong>Veuillez corriger les points suivants :</strong>
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('register-submit')) ?>" method="post">
                <?= Csrf::field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="prenom" class="form-label">Prénom <span class="req">*</span></label>
                        <input type="text" id="prenom" name="prenom" class="form-control" required
                               value="<?= e($old['prenom'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="nom" class="form-label">Nom <span class="req">*</span></label>
                        <input type="text" id="nom" name="nom" class="form-control" required
                               value="<?= e($old['nom'] ?? '') ?>">
                    </div>
                    <div class="form-group full">
                        <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" required
                               value="<?= e($old['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" class="form-control"
                               value="<?= e($old['telephone'] ?? '') ?>" placeholder="+33 6 00 00 00 00">
                    </div>
                    <div class="form-group">
                        <label for="adresse" class="form-label">Adresse (pour livraison)</label>
                        <input type="text" id="adresse" name="adresse" class="form-control"
                               value="<?= e($old['adresse'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="mot_de_passe" class="form-label">Mot de passe <span class="req">*</span></label>
                        <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required minlength="8">
                        <span class="form-hint">8 caractères minimum</span>
                    </div>
                    <div class="form-group">
                        <label for="mot_de_passe_confirm" class="form-label">Confirmer le mot de passe <span class="req">*</span></label>
                        <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" class="form-control" required minlength="8">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Créer mon compte</button>
            </form>
            <p class="text-center mt-3 mb-0">
                Déjà inscrit ? <a href="<?= e(url('login')) ?>"><strong>Se connecter</strong></a>
            </p>
        </div>
    </div>
</section>
