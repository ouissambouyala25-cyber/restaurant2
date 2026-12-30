<?php
/**
 * D10 / D11 / D12 (Bouyala & Benchinech) : Routes de réservation, vérification dispo et annulation.
 */

$router->get('reservation', [ReservationController::class, 'form']);
$router->post('reservation-submit', [ReservationController::class, 'submit']);

// Endpoint JSON temps réel (D11)
$router->get('api-disponibilites', [ReservationController::class, 'checkDisponibilite']);

// Confirmation & annulation (D12)
$router->get('reservation-confirmation', [ReservationController::class, 'confirmation']);
$router->get('annuler-reservation', [ReservationController::class, 'showCancelForm']);
$router->post('annuler-reservation-submit', [ReservationController::class, 'cancel']);
