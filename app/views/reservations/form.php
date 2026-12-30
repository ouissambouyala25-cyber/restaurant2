<?php
/**
 * D10 (Bouyala) : Formulaire de réservation de tables avec créneaux interactifs (D11).
 */
$midi = array_filter($creneaux, static fn (array $c): bool => $c['service'] === 'midi');
$soir = array_filter($creneaux, static fn (array $c): bool => $c['service'] === 'soir');
$nbDispos = count(array_filter($creneaux, static fn (array $c): bool => $c['disponible']));
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Votre table vous attend</span>
        <h1>Réserver une table</h1>
        <p>Sélectionnez votre date, le nombre de convives et un créneau disponible. Confirmation immédiate.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="reservation-layout">
            <div class="card">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <div>
                            <strong>Impossible de valider votre réservation :</strong>
                            <ul>
                                <?php foreach ($errors as $err): ?>
                                    <li><?= e($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= e(url('reservation-submit')) ?>" method="post" id="reservation-form">
                    <?= Csrf::field() ?>
                    <h2>1. Date &amp; convives</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="date_reservation" class="form-label">Date souhaitée <span class="req">*</span></label>
                            <input type="date" id="date_reservation" name="date_reservation" class="form-control" required
                                   min="<?= e(date('Y-m-d')) ?>" value="<?= e($old['date_reservation'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="nb_personnes" class="form-label">Nombre de personnes <span class="req">*</span></label>
                            <select id="nb_personnes" name="nb_personnes" class="form-control" required>
                                <?php for ($i = 1; $i <= $maxCap; $i++): ?>
                                    <option value="<?= $i ?>" <?= (int) ($old['nb_personnes'] ?? 2) === $i ? 'selected' : '' ?>>
                                        <?= $i ?> <?= $i > 1 ? 'personnes' : 'personne' ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="slots-section">
                        <label class="form-label">2. Choisissez un créneau disponible <span class="req">*</span></label>
                        <input type="hidden" id="heure_reservation" name="heure_reservation" value="<?= e($old['heure_reservation'] ?? '') ?>">
                        <div id="availability-status" class="availability-status <?= empty($creneaux) ? 'closed' : ($nbDispos === 0 ? 'full' : '') ?>">
                            <?php if (empty($creneaux)): ?>
                                Le restaurant est fermé à cette date. Merci de choisir un autre jour.
                            <?php elseif ($nbDispos === 0): ?>
                                Complet pour <?= (int) ($old['nb_personnes'] ?? 2) ?> personne(s) à cette date.
                            <?php else: ?>
                                <?= $nbDispos ?> créneau(x) disponible(s) pour <?= (int) ($old['nb_personnes'] ?? 2) ?> personne(s).
                            <?php endif; ?>
                        </div>
                        <div id="slots-container">
                            <?php if (!empty($midi)): ?>
                                <div class="slots-group-label">Service du midi</div>
                                <div class="slots-grid">
                                    <?php foreach ($midi as $c): ?>
                                        <button type="button"
                                                class="slot-btn <?= ($old['heure_reservation'] ?? '') === $c['heure'] && $c['disponible'] ? 'selected' : '' ?>"
                                                data-time="<?= e($c['heure']) ?>"
                                                title="<?= $c['disponible'] ? e($c['tables_libres'] . ' table(s) disponible(s)') : 'Complet' ?>"
                                                <?= $c['disponible'] ? '' : 'disabled' ?>>
                                            <?= e($c['heure']) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($soir)): ?>
                                <div class="slots-group-label">Service du soir</div>
                                <div class="slots-grid">
                                    <?php foreach ($soir as $c): ?>
                                        <button type="button"
                                                class="slot-btn <?= ($old['heure_reservation'] ?? '') === $c['heure'] && $c['disponible'] ? 'selected' : '' ?>"
                                                data-time="<?= e($c['heure']) ?>"
                                                title="<?= $c['disponible'] ? e($c['tables_libres'] . ' table(s) disponible(s)') : 'Complet' ?>"
                                                <?= $c['disponible'] ? '' : 'disabled' ?>>
                                            <?= e($c['heure']) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h2 class="mt-3">3. Vos coordonnées</h2>
                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="nom_client" class="form-label">Nom complet <span class="req">*</span></label>
                            <input type="text" id="nom_client" name="nom_client" class="form-control" required
                                   value="<?= e($old['nom_client'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="email_client" class="form-label">Adresse e-mail <span class="req">*</span></label>
                            <input type="email" id="email_client" name="email_client" class="form-control" required
                                   value="<?= e($old['email_client'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="telephone_client" class="form-label">Téléphone <span class="req">*</span></label>
                            <input type="tel" id="telephone_client" name="telephone_client" class="form-control" required
                                   value="<?= e($old['telephone_client'] ?? '') ?>">
                        </div>
                        <div class="form-group full">
                            <label for="commentaire" class="form-label">Demande particulière (allergie, anniversaire, terrasse…)</label>
                            <textarea id="commentaire" name="commentaire" class="form-control" maxlength="500"><?= e($old['commentaire'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Confirmer ma réservation</button>
                </form>
            </div>

            <aside class="card" style="border-top: 3px solid var(--gold);">
                <h3>Horaires d'ouverture</h3>
                <table class="horaires-mini-table">
                    <tbody>
                        <?php foreach ($horaires as $h): ?>
                            <tr>
                                <td><strong><?= e(nomJour((int) $h['jour_semaine'])) ?></strong></td>
                                <td>
                                    <?php if (!empty($h['est_ferme'])): ?>
                                        <span style="color: var(--terracotta);">Fermé</span>
                                    <?php else: ?>
                                        <?php
                                            $parts = [];
                                            if ($h['midi_ouverture'] && $h['midi_fermeture']) {
                                                $parts[] = formatTime($h['midi_ouverture']) . '–' . formatTime($h['midi_fermeture']);
                                            }
                                            if ($h['soir_ouverture'] && $h['soir_fermeture']) {
                                                $parts[] = formatTime($h['soir_ouverture']) . '–' . formatTime($h['soir_fermeture']);
                                            }
                                            echo e(implode(' · ', $parts));
                                        ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="mt-3" style="padding-top:1.25rem; border-top:1px solid var(--border);">
                    <h4>Conditions</h4>
                    <p style="font-size:0.88rem;">Votre table est conservée 15 minutes après l'heure réservée. Pour tout groupe supérieur à <?= (int) $maxCap ?> personnes, contactez-nous directement.</p>
                    <a href="<?= e(url('annuler-reservation')) ?>" class="btn btn-outline btn-sm btn-block mt-2">Consulter ou annuler une réservation</a>
                </div>
            </aside>
        </div>
    </div>
</section>
