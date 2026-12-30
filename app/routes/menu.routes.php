<?php
/**
 * D04 / D05 (Benchinech) : Routes du menu public et du CRUD admin plats & catégories.
 */

// Catalogue public & détail d'un plat (D04)
$router->get('menu', [MenuController::class, 'index']);
$router->get('plat', [MenuController::class, 'detail']);

// Administration des plats & catégories (D05)
$router->get('admin-plats', [AdminPlatController::class, 'index']);
$router->get('admin-plat-new', [AdminPlatController::class, 'createForm']);
$router->post('admin-plat-store', [AdminPlatController::class, 'store']);
$router->get('admin-plat-edit', [AdminPlatController::class, 'editForm']);
$router->post('admin-plat-update', [AdminPlatController::class, 'update']);
$router->post('admin-plat-toggle', [AdminPlatController::class, 'toggle']);
$router->post('admin-plat-delete', [AdminPlatController::class, 'delete']);

$router->post('admin-categorie-store', [AdminPlatController::class, 'storeCategorie']);
$router->post('admin-categorie-delete', [AdminPlatController::class, 'deleteCategorie']);
