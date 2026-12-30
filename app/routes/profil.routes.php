<?php
/**
 * D16 (Bouyala) : Routes du profil client.
 */

$router->get('profil', [ProfilController::class, 'index']);
$router->get('profil-edit', [ProfilController::class, 'editForm']);
$router->post('profil-update', [ProfilController::class, 'update']);
$router->post('profil-password', [ProfilController::class, 'updatePassword']);
