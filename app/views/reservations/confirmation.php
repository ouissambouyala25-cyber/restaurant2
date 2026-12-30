<?php
/**
 * D12 (Bouyala) : Récapitulatif et confirmation de réservation avec numéro et annulation.
 */
$badge = statutReservationBadge($reservation['statut']);
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Confirmation</span>
        <h1>Votre table est réservée</h1>
        <p>Nous nous réjouissons de vous accueillir chez Maison Sève.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="recap-box">
            <div class="text-center">
                <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
                <div class="mt-2">Numéro de réservation</div>
                <div class="confirmation-code"><?= e($reservation['numero_confirmation']) ?></div>
                <p class="form-hint">Un e-mail de confirmation a été préparé pour <strong><?= e($reservation['email_client']) ?></strong>.</p>
            </div>

            <div class="recap-details">
                <div class="recap-item">
                    <span>Date</span>
                    <strong><?= e(formatDate($reservation['date_reservation'])) ?></strong>
                </div>
                <div class="recap-item">
                    <span>Heure</span>
                    <strong><?= e(formatTime($reservation['heure_reservation'])) ?></strong>
                </div>
                <div class="recap-item">
                    <span>Convives</span>
                    <strong><?= (int) $reservation['nb_personnes'] ?> personne(s)</strong>
                </div>
                <div class="recap-item">
                    <span>Table attribuée</span>
                    <strong><?= e($reservation['table_nom'] ? $reservation['table_nom'] . ' (' . $reservation['table_numero'] . ')' : 'Attribution à l\'arrivée') ?></strong>
                </div>
                <div class="recap-item">
                    <span>Nom</span>
                    <strong><?= e($reservation['nom_client']) ?></strong>
                </div>
                <div class="recap-item">
                    <span>Téléphone</span>
                    <strong><?= e($reservation['telephone_client']) ?></strong>
                </div>
                <?php if (!empty($reservation['commentaire'])): ?>
                    <div class="recap-item" style="grid-column: 1 / -1;">
                        <span>Demande particulière</span>
                        <strong><?= e($reservation['commentaire']) ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:0.75rem; justify-content:center; margin-top:2rem;">
                <a href="<?= e(url('menu')) ?>" class="btn btn-green">Découvrir la carte</a>
                <?php if (in_array($reservation['statut'], ['en_attente', 'confirmee'], true)): ?>
                    <form action="<?= e(url('annuler-reservation-submit')) ?>" method="post"
                          data-confirm="Souhaitez-vous vraiment annuler cette réservation ?">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="numero" value="<?= e($reservation['numero_confirmation']) ?>">
                        <input type="hidden" name="email" value="<?= e($reservation['email_client']) ?>">
                        <button type="submit" class="btn btn-danger">Annuler la réservation</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
