<?php
/**
 * D01 (Bouyala) : Contrôleur de base partagé.
 * Centralise le rendu des vues, les redirections et le contrôle d'accès (auth / admin).
 */

abstract class Controller
{
    /**
     * Affiche une vue entourée du layout commun (header + footer).
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): void
    {
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'Vue introuvable : ' . e($view);
            return;
        }

        // Injecte les données en variables locales dans la vue
        extract($data, EXTR_SKIP);

        $pageTitle = $pageTitle ?? config('app')['name'] ?? 'Maison Sève';
        $extraCss  = $extraCss ?? [];
        $extraJs   = $extraJs ?? [];

        require APP_PATH . '/views/layouts/header.php';
        require $viewFile;
        require APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Renvoie une réponse JSON propre (utilisée par la vérification AJAX de disponibilité).
     *
     * @param array<string, mixed> $payload
     */
    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redirige vers une route interne en conservant d'éventuels paramètres GET.
     *
     * @param array<string, string|int> $params
     */
    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    /**
     * Exige que l'utilisateur soit connecté.
     */
    protected function requireAuth(): array
    {
        $user = currentUser();
        if ($user === null) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? url('profil');
            setFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
            $this->redirect('login');
        }
        return $user;
    }

    /**
     * Exige un compte administrateur actif (sécurité côté serveur).
     */
    protected function requireAdmin(): array
    {
        $user = $this->requireAuth();
        if (($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            $this->render('errors/404', [
                'pageTitle'    => 'Accès refusé',
                'errorCode'    => 403,
                'errorMessage' => 'Cette section est réservée aux administrateurs du restaurant.',
            ]);
            exit;
        }
        return $user;
    }

    /**
     * Génère un code de confirmation lisible et unique (ex: RES-20261230-A4F9).
     */
    protected function generateCode(string $prefix): string
    {
        $date = date('Ymd');
        $rand = strtoupper(bin2hex(random_bytes(3)));
        return sprintf('%s-%s-%s', $prefix, $date, $rand);
    }
}
