<?php
/**
 * D03 (Bouyala) : Routes d'authentification (inscription, connexion, déconnexion).
 */

$router->get('login', [AuthController::class, 'showLogin']);
$router->post('login-submit', [AuthController::class, 'login']);

$router->get('register', [AuthController::class, 'showRegister']);
$router->post('register-submit', [AuthController::class, 'register']);

$router->post('logout', [AuthController::class, 'logout']);
