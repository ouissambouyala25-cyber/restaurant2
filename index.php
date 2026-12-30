<?php
/**
 * D01 (Bouyala) : Point d'entrée unique de l'application Maison Sève.
 * Charge le socle commun (bootstrap), enregistre les fichiers de routes séparés
 * par tâche puis exécute le routeur frontal.
 */

require_once __DIR__ . '/app/core/bootstrap.php';

$router = new Router();

// Page d'accueil (D01)
$router->get('accueil', [AccueilController::class, 'index']);

// Chargement modulaire des routes par tâche (facilite le travail en binôme sans conflit Git)
$routeFiles = glob(__DIR__ . '/app/routes/*.routes.php');
if ($routeFiles !== false) {
    sort($routeFiles);
    foreach ($routeFiles as $routeFile) {
        require $routeFile;
    }
}

// Résolution de la route demandée (?page=...)
$page   = isset($_GET['page']) ? trim((string) $_GET['page']) : 'accueil';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($page === '' ? 'accueil' : $page, $method);
