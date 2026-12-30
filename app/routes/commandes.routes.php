<?php
/**
 * D14 / D15 (Bouyala & Benchinech) : Routes de validation et suivi des commandes.
 */

// Validation de commande (D14)
$router->get('commande', [CommandeController::class, 'checkout']);
$router->post('commande-submit', [CommandeController::class, 'submit']);
$router->get('commande-confirmation', [CommandeController::class, 'confirmation']);

// Suivi client & gestion admin (D15)
$router->get('suivi-commande', [SuiviCommandeController::class, 'suiviClient']);
$router->get('admin-commandes', [SuiviCommandeController::class, 'adminIndex']);
$router->post('admin-commande-statut', [SuiviCommandeController::class, 'adminUpdateStatut']);
