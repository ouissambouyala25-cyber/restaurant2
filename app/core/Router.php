<?php
/**
 * D01 (Bouyala) : Routeur léger basé sur le paramètre ?page=...
 * Garantit la compatibilité totale entre XAMPP (sous-dossier /restaurant)
 * et InfinityFree (racine du domaine) sans réécriture fragile.
 */

class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $route, array $handler): void
    {
        $this->routes['GET'][$route] = $handler;
    }

    public function post(string $route, array $handler): void
    {
        $this->routes['POST'][$route] = $handler;
    }

    public function dispatch(string $route, string $method): void
    {
        $method = strtoupper($method);
        if (!isset($this->routes[$method][$route])) {
            $this->renderError(404, 'La page demandée est introuvable.');
            return;
        }

        // Vérification CSRF automatique sur toutes les requêtes POST (D21)
        if ($method === 'POST' && !Csrf::verifyRequest()) {
            setFlash('error', 'Votre session a expiré ou le formulaire est invalide. Merci de réessayer.');
            $fallback = $_SERVER['HTTP_REFERER'] ?? url('accueil');
            // Empêche toute redirection ouverte vers un autre domaine
            if (!str_starts_with($fallback, 'http://') && !str_starts_with($fallback, 'https://')) {
                $fallback = url('accueil');
            }
            $host = $_SERVER['HTTP_HOST'] ?? '';
            $parsedHost = parse_url($fallback, PHP_URL_HOST);
            if ($parsedHost && $host && strcasecmp($parsedHost, explode(':', $host)[0]) !== 0) {
                $fallback = url('accueil');
            }
            header('Location: ' . $fallback);
            exit;
        }

        [$controllerClass, $action] = $this->routes[$method][$route];
        if (!class_exists($controllerClass) || !method_exists($controllerClass, $action)) {
            $this->renderError(500, 'Action introuvable sur le serveur.');
            return;
        }

        $controller = new $controllerClass();
        $controller->$action();
    }

    private function renderError(int $code, string $message): void
    {
        http_response_code($code);
        $pageTitle = $code === 404 ? 'Page introuvable' : 'Erreur serveur';
        $errorCode = $code;
        $errorMessage = $message;
        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/errors/404.php';
        require APP_PATH . '/views/layouts/footer.php';
    }
}
