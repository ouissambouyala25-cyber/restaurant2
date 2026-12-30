<?php
/**
 * D08 / D09 (Benchinech) : Routes d'administration des horaires et des créneaux.
 */

$router->get('admin-horaires', [AdminHoraireController::class, 'index']);
$router->post('admin-horaires-update', [AdminHoraireController::class, 'updateHoraires']);

$router->get('admin-creneau-new', [AdminHoraireController::class, 'createCreneauForm']);
$router->post('admin-creneau-store', [AdminHoraireController::class, 'storeCreneau']);
$router->post('admin-creneau-toggle', [AdminHoraireController::class, 'toggleCreneau']);
$router->post('admin-creneau-delete', [AdminHoraireController::class, 'deleteCreneau']);
