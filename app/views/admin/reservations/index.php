<?php
/**
 * D18 (Bouyala) : Espace administrateur — gestion des réservations.
 */
require APP_PATH . '/views/layouts/admin_nav.php';
?>
<div class="container admin-content">
    <div class="admin-toolbar">
        <form action="index.php" method="get" class="filter-form">
            <input type="hidden" name="page" value="admin-reservations">
            <select name="statut" class="form-control">
                <?php foreach (['tous' => 'Tous les statuts', 'en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $k => $v): ?>
                    <option value="<?= $k ?>" <?= $statut === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="date" class="form-control" value="<?= e($date) ?>">
            <input type="search" name="q" class="form-control" placeholder="N°, nom ou e-mail…" value="<?= e($recherche) ?>">
            <button type="submit" class="btn btn-green btn-sm">Filtrer</button>
            <a href="<?= e(url('admin-reservations')) ?>" class="btn btn-ghost btn-sm">Réinitialiser</a>
        </form>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Date &amp; heure</th>
                    <th>Client</th>
                    <th>Pers.</th>
                    <th>Statut &amp; Table</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservations)): ?>
                    <tr><td colspan="6" class="text-center">Aucune réservation trouvée.</td></tr>
                <?php else: ?>
                    <?php foreach ($reservations as $r): ?>
                        <?php $b = statutReservationBadge($r['statut']); ?>
                        <tr>
                            <td>
                                <strong><?= e($r['numero_confirmation']) ?></strong><br>
                                <small style="color:var(--ink-muted);"><?= e(formatDateTime($r['cree_le'])) ?></small>
                            </td>
                            <td>
                                <strong><?= e(formatDate($r['date_reservation'])) ?></strong><br>
                                <span><?= e(formatTime($r['heure_reservation'])) ?></span>
                            </td>
                            <td>
                                <strong><?= e($r['nom_client']) ?></strong><br>
                                <small style="color:var(--ink-muted);"><?= e($r['email_client']) ?> · <?= e($r['telephone_client']) ?></small>
                                <?php if (!empty($r['commentaire'])): ?>
                                    <br><small style="color:var(--terracotta);"><em><?= e($r['commentaire']) ?></em></small>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= (int) $r['nb_personnes'] ?></strong></td>
                            <td><span class="badge <?= e($b['class']) ?>"><?= e($b['label']) ?></span></td>
                            <td>
                                <form action="<?= e(url('admin-reservation-update')) ?>" method="post" class="inline-form">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <select name="table_id" class="form-control" aria-label="Attribuer une table">
                                        <option value="">Sans table</option>
                                        <?php foreach ($tables as $t): ?>
                                            <option value="<?= (int) $t['id'] ?>" <?= (int) ($r['table_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>>
                                                <?= e($t['numero']) ?> (<?= (int) $t['capacite'] ?>p)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="statut" class="form-control" aria-label="Statut de la réservation">
                                        <?php foreach (['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $k => $v): ?>
                                            <option value="<?= $k ?>" <?= $r['statut'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">OK</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
