<?php
/**
 * D17 (Benchinech) : Routes du tableau de bord administrateur.
 */

$router->get('admin-dashboard', [AdminDashboardController::class, 'index']);
