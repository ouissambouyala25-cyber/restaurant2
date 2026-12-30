<?php
/**
 * D21 (Benchinech) : Protection CSRF (Cross-Site Request Forgery).
 * Génère un jeton unique en session et valide chaque formulaire POST.
 */

class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Retourne le champ HTML caché prêt à insérer dans un formulaire <form method="post">.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(self::token()) . '">';
    }

    /**
     * Vérifie le jeton transmis dans POST (ou dans l'en-tête X-CSRF-Token).
     */
    public static function verifyRequest(): bool
    {
        $sessionToken = $_SESSION[self::SESSION_KEY] ?? '';
        if ($sessionToken === '') {
            return false;
        }

        $submitted = $_POST['_csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($submitted) || $submitted === '') {
            return false;
        }

        return hash_equals($sessionToken, $submitted);
    }
}
