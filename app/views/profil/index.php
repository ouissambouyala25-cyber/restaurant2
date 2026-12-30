<?php
/**
 * D16 (Bouyala) : Tableau de profil client (coordonnées, réservations, commandes).
 */
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Espace personnel</span>
        <h1>Bonjour, <?= e($user['prenom']) ?></h1>
        <p>Retrouvez vos coordonnées, vos réservations à venir et le suivi de vos commandes.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="profile-grid">
            <aside class="card">
                <h2>Mes informations</h2>
                <p><strong>Nom :</strong> <?= e($user['prenom'] . ' ' . $user['nom']) ?></p>
                <p><strong>E-mail :</strong> <?= e($user['email']) ?></p>
                <p><strong>Téléphone :</strong> <?= e($user['telephone'] ?: 'Non renseigné') ?></p>
                <p><strong>Adresse :</strong> <?= e($user['adresse'] ?: 'Non renseignée') ?></p>
                <p><strong>Rôle :</strong> <span class="badge <?= $user['role'] === 'admin' ? 'badge-gold' : 'badge-green' ?>"><?= e(ucfirst($user['role'])) ?></span></p>
                <div class="mt-3" style="display:grid; gap:0.65rem;">
                    <a href="<?= e(url('profil-edit')) ?>" class="btn btn-green btn-block">Modifier mon profil</a>
                    <?php if ($user['role'] === 'admin'): ?>
                        <a href="<?= e(url('admin-dashboard')) ?>" class="btn btn-primary btn-block">Ouvrir l'espace admin</a>
                    <?php endif; ?>
                </div>
            </aside>

            <div>
                <div class="card mb-3">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:1rem;">
                        <h2 style="margin:0;">Mes réservations</h2>
                        <a href="<?= e(url('reservation')) ?>" class="btn btn-outline btn-sm">+ Nouvelle</a>
                    </div>
                    <?php if (empty($reservations)): ?>
                        <p class="mb-0">Vous n'avez aucune réservation enregistrée pour le moment.</p>
                    <?php else: ?>
                        <?php foreach ($reservations as $r): ?>
                            <?php $badge = statutReservationBadge($r['statut']); ?>
                            <div class="order-mini-card">
                                <div class="order-mini-head">
                                    <strong><?= e($r['numero_confirmation']) ?></strong>
                                    <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
                                </div>
                                <div style="font-size:0.9rem; color:var(--ink-muted);">
                                    Le <strong><?= e(formatDate($r['date_reservation'])) ?></strong> à <strong><?= e(formatTime($r['heure_reservation'])) ?></strong>
                                    · <?= (int) $r['nb_personnes'] ?> pers.
                                    <?php if (!empty($r['table_nom'])): ?> · <?= e($r['table_nom']) ?><?php endif; ?>
                                </div>
                                <?php if (in_array($r['statut'], ['en_attente', 'confirmee'], true)): ?>
                                    <form action="<?= e(url('annuler-reservation-submit')) ?>" method="post" class="mt-1"
                                          data-confirm="Annuler cette réservation ?">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="numero" value="<?= e($r['numero_confirmation']) ?>">
                                        <input type="hidden" name="email" value="<?= e($r['email_client']) ?>">
                                        <input type="hidden" name="redirect_to" value="profil">
                                        <button type="submit" class="btn btn-danger btn-sm">Annuler</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="card">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:1rem;">
                        <h2 style="margin:0;">Mes commandes</h2>
                        <a href="<?= e(url('menu')) ?>" class="btn btn-outline btn-sm">Commander</a>
                    </div>
                    <?php if (empty($commandes)): ?>
                        <p class="mb-0">Vous n'avez encore passé aucune commande en ligne.</p>
                    <?php else: ?>
                        <?php foreach ($commandes as $c): ?>
                            <?php $badge = statutCommandeBadge($c['statut']); ?>
                            <div class="order-mini-card">
                                <div class="order-mini-head">
                                    <strong><?= e($c['numero_confirmation']) ?></strong>
                                    <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
                                </div>
                                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:0.5rem; font-size:0.9rem;">
                                    <span><?= e(formatDateTime($c['cree_le'])) ?> · <?= $c['mode_reception'] === 'livraison' ? 'Livraison' : 'Retrait' ?> · <strong><?= e(formatPrice($c['montant_total'])) ?></strong></span>
                                    <a href="<?= e(url('suivi-commande', ['numero' => $c['numero_confirmation'], 'email' => $c['email_client']])) ?>" class="btn btn-outline btn-sm">Suivre</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
