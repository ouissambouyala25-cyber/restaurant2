<?php
/**
 * D06 / D07 (Bouyala) : Routes d'administration des tables du restaurant.
 */

$router->get('admin-tables', [AdminTableController::class, 'index']);
$router->get('admin-table-new', [AdminTableController::class, 'createForm']);
$router->post('admin-table-store', [AdminTableController::class, 'store']);
$router->get('admin-table-edit', [AdminTableController::class, 'editForm']);
$router->post('admin-table-update', [AdminTableController::class, 'update']);
$router->post('admin-table-delete', [AdminTableController::class, 'delete']);
