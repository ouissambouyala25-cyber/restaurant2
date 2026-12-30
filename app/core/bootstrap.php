<?php
/**
 * D01 (Bouyala) : Amorceur commun de l'application.
 * Initialise la configuration, la session sécurisée, le fuseau horaire,
 * les utilitaires et un autoloader PHP simple (sans Composer).
 */

define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');

// Chargement de la configuration locale (ignorée par Git)
$configPath = ROOT_PATH . '/config/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Configuration manquante</title></head>';
    echo '<body style="font-family:sans-serif;max-width:640px;margin:4rem auto;padding:2rem;background:#FAF6EF;color:#1F3D2F;">';
    echo '<h1>Configuration introuvable</h1>';
    echo '<p>Copiez <code>config/config.example.php</code> vers <code>config/config.php</code> et renseignez vos identifiants MySQL.</p>';
    echo '</body></html>';
    exit;
}

$GLOBALS['config'] = require $configPath;

// Fuseau horaire
date_default_timezone_set($GLOBALS['config']['app']['timezone'] ?? 'Europe/Paris');

// Gestion des erreurs adaptée local vs production
$debug = !empty($GLOBALS['config']['app']['debug']);
error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');

// En-têtes de sécurité HTTP envoyés côté PHP (utile même si mod_headers est absent)
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// Session sécurisée (D01 / D21)
if (session_status() === PHP_SESSION_NONE) {
    $sessionCfg = $GLOBALS['config']['session'] ?? [];
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    session_name($sessionCfg['name'] ?? 'maison_seve_sess');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    // Expiration automatique après inactivité
    $maxLifetime = (int) ($sessionCfg['lifetime'] ?? 7200);
    if (isset($_SESSION['_last_activity']) && (time() - (int) $_SESSION['_last_activity']) > $maxLifetime) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['_last_activity'] = time();
}

// Autoloader simple pour core, models et controllers (compatible PHP 8 sans Composer)
spl_autoload_register(static function (string $className): void {
    $directories = [
        APP_PATH . '/core/',
        APP_PATH . '/models/',
        APP_PATH . '/controllers/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $className . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

// Fonctions utilitaires globales
require_once APP_PATH . '/core/helpers.php';
