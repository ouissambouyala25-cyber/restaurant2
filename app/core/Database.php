<?php
/**
 * D01 (Bouyala) : Gestionnaire de connexion PDO unique (Singleton).
 * Toutes les requêtes SQL de l'application passent par des requêtes préparées.
 */

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $db = config('db');
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $db['host'] ?? 'localhost',
            $db['port'] ?? '3306',
            $db['dbname'] ?? 'restaurant_db',
            $db['charset'] ?? 'utf8mb4'
        );

        try {
            self::$instance = new PDO($dsn, $db['user'] ?? '', $db['pass'] ?? '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Erreur de connexion PDO : ' . $e->getMessage());
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
            $debug = !empty(config('app')['debug']);
            echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Base de données indisponible</title></head>';
            echo '<body style="font-family:sans-serif;max-width:640px;margin:4rem auto;padding:2rem;background:#FAF6EF;color:#1F3D2F;">';
            echo '<h1>Service temporairement indisponible</h1>';
            echo '<p>Impossible de se connecter à la base de données MySQL. Vérifiez que le service est démarré et que <code>config/config.php</code> est bien configuré.</p>';
            if ($debug) {
                echo '<p style="color:#C4622D;font-size:.9rem;"><strong>Détail (mode debug) :</strong> ' . e($e->getMessage()) . '</p>';
            }
            echo '</body></html>';
            exit;
        }

        return self::$instance;
    }
}
