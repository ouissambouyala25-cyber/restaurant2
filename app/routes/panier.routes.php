<?php
/**
 * D13 (Benchinech) : Routes du panier de commande.
 */

$router->get('panier', [PanierController::class, 'index']);
$router->post('panier-add', [PanierController::class, 'add']);
$router->post('panier-update', [PanierController::class, 'update']);
$router->post('panier-remove', [PanierController::class, 'remove']);
$router->post('panier-clear', [PanierController::class, 'clear']);
