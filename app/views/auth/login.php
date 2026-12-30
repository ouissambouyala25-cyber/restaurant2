<?php
/**
 * D03 (Bouyala) : Vue de connexion utilisateur.
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Espace membre</span>
        <h1>Connexion</h1>
        <p>Accédez à vos réservations, votre historique de commandes et vos informations personnelles.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card card-narrow">
            <form action="<?= e(url('login-submit')) ?>" method="post" novalidate>
                <?= Csrf::field() ?>
                <div class="form-group">
                    <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" required autocomplete="email"
                           value="<?= e($old['email'] ?? '') ?>" placeholder="vous@exemple.fr">
                </div>
                <div class="form-group">
                    <label for="mot_de_passe" class="form-label">Mot de passe <span class="req">*</span></label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Se connecter</button>
            </form>
            <p class="text-center mt-3 mb-0">
                Pas encore de compte ? <a href="<?= e(url('register')) ?>"><strong>Créer un compte client</strong></a>
            </p>
        </div>
    </div>
</section>
