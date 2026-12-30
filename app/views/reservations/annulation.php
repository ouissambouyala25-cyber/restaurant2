<?php
/**
 * D12 (Bouyala) : Recherche, consultation et annulation d'une réservation.
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Gestion de votre visite</span>
        <h1>Ma réservation</h1>
        <p>Retrouvez votre réservation grâce à votre numéro et votre adresse e-mail afin de la consulter ou de l'annuler.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card card-narrow" style="max-width: 680px;">
            <form action="index.php" method="get" class="form-grid" style="align-items:end;">
                <input type="hidden" name="page" value="annuler-reservation">
                <div class="form-group mb-0">
                    <label for="numero" class="form-label">Numéro de réservation <span class="req">*</span></label>
                    <input type="text" id="numero" name="numero" class="form-control" required
                           value="<?= e($numero) ?>" placeholder="Ex : RES-20261230-A1B2C3">
                </div>
                <div class="form-group mb-0">
                    <label for="email" class="form-label">Adresse e-mail <span class="req">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" required
                           value="<?= e($email) ?>" placeholder="vous@exemple.fr">
                </div>
                <div class="form-group full mb-0">
                    <button type="submit" class="btn btn-green btn-block">Consulter ma réservation</button>
                </div>
            </form>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-error mt-3" style="max-width:680px; margin-left:auto; margin-right:auto;">
                <span><?= e($erreur) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($reservation): ?>
            <?php $badge = statutReservationBadge($reservation['statut']); ?>
            <div class="recap-box mt-4">
                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:1rem;">
                    <div>
                        <span class="form-hint">Réservation</span>
                        <h2 style="margin:0;"><?= e($reservation['numero_confirmation']) ?></h2>
                    </div>
                    <span class="badge <?= e($badge['class']) ?>" style="font-size:0.9rem; padding:0.45rem 1rem;"><?= e($badge['label']) ?></span>
                </div>

                <div class="recap-details">
                    <div class="recap-item">
                        <span>Date &amp; heure</span>
                        <strong><?= e(formatDate($reservation['date_reservation'])) ?> à <?= e(formatTime($reservation['heure_reservation'])) ?></strong>
                    </div>
                    <div class="recap-item">
                        <span>Personnes</span>
                        <strong><?= (int) $reservation['nb_personnes'] ?> personne(s)</strong>
                    </div>
                    <div class="recap-item">
                        <span>Table</span>
                        <strong><?= e($reservation['table_nom'] ? $reservation['table_nom'] . ' (' . $reservation['table_numero'] . ')' : 'En attente') ?></strong>
                    </div>
                    <div class="recap-item">
                        <span>Client</span>
                        <strong><?= e($reservation['nom_client']) ?></strong>
                    </div>
                </div>

                <?php if (in_array($reservation['statut'], ['en_attente', 'confirmee'], true)): ?>
                    <form action="<?= e(url('annuler-reservation-submit')) ?>" method="post" class="text-center"
                          data-confirm="Confirmer l'annulation définitive de cette réservation ?">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="numero" value="<?= e($reservation['numero_confirmation']) ?>">
                        <input type="hidden" name="email" value="<?= e($reservation['email_client']) ?>">
                        <button type="submit" class="btn btn-danger">Annuler cette réservation</button>
                    </form>
                <?php else: ?>
                    <p class="text-center mb-0">Cette réservation ne peut plus être annulée.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
