<?php
/**
 * D18 (Bouyala) : Routes d'administration des réservations.
 */

$router->get('admin-reservations', [AdminReservationController::class, 'index']);
$router->post('admin-reservation-update', [AdminReservationController::class, 'update']);
