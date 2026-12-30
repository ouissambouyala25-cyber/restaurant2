<?php
/**
 * D01 (Bouyala) : Fonctions utilitaires globales pour les vues et contrôleurs.
 */

/**
 * Lit une section de la configuration globale.
 *
 * @return mixed
 */
function config(string $key, mixed $default = null): mixed
{
    $cfg = $GLOBALS['config'] ?? [];
    foreach (explode('.', $key) as $segment) {
        if (!is_array($cfg) || !array_key_exists($segment, $cfg)) {
            return $default;
        }
        $cfg = $cfg[$segment];
    }
    return $cfg;
}

/**
 * Échappe systématiquement les sorties HTML contre les failles XSS (D21).
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Construit un lien relatif vers une route du routeur frontal (?page=...).
 *
 * @param array<string, string|int> $params
 */
function url(string $page = 'accueil', array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($query);
}

/**
 * Retourne un chemin relatif vers un fichier statique (CSS, JS, image).
 */
function asset(string $path): string
{
    return ltrim($path, '/');
}

/**
 * Retourne le nombre total d'articles dans le panier (badge header).
 */
function cartCount(): int
{
    $cart = $_SESSION['panier'] ?? [];
    $total = 0;
    foreach ($cart as $qty) {
        $total += max(0, (int) $qty);
    }
    return $total;
}

/**
 * Formate un prix en euros avec virgule française.
 */
function formatPrice(float|int|string $amount): string
{
    $currency = config('app.currency', '€');
    return number_format((float) $amount, 2, ',', ' ') . ' ' . $currency;
}

/**
 * Formate une date MySQL (YYYY-MM-DD) en format français lisible.
 */
function formatDate(string $date): string
{
    $ts = strtotime($date);
    if ($ts === false) {
        return $date;
    }
    return date('d/m/Y', $ts);
}

/**
 * Formate une date+heure MySQL en format français lisible.
 */
function formatDateTime(string $datetime): string
{
    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }
    return date('d/m/Y à H:i', $ts);
}

/**
 * Formate une heure SQL (HH:MM:SS) en HHhMM.
 */
function formatTime(?string $time): string
{
    if (!$time) {
        return '—';
    }
    return substr($time, 0, 5);
}

/**
 * Retourne le nom du jour en français à partir de l'index ISO (1=lundi..7=dimanche).
 */
function nomJour(int $jour): string
{
    $jours = [
        1 => 'Lundi',
        2 => 'Mardi',
        3 => 'Mercredi',
        4 => 'Jeudi',
        5 => 'Vendredi',
        6 => 'Samedi',
        7 => 'Dimanche',
    ];
    return $jours[$jour] ?? 'Inconnu';
}

/**
 * Libellé lisible et classe badge d'un statut de commande.
 *
 * @return array{label: string, class: string}
 */
function statutCommandeBadge(string $statut): array
{
    return match ($statut) {
        'nouvelle'       => ['label' => 'Nouvelle', 'class' => 'badge-gold'],
        'en_preparation' => ['label' => 'En préparation', 'class' => 'badge-terracotta'],
        'prete'          => ['label' => 'Prête', 'class' => 'badge-green'],
        'en_livraison'   => ['label' => 'En livraison', 'class' => 'badge-terracotta'],
        'terminee'       => ['label' => 'Terminée', 'class' => 'badge-dark'],
        'annulee'        => ['label' => 'Annulée', 'class' => 'badge-muted'],
        default          => ['label' => ucfirst($statut), 'class' => 'badge-muted'],
    };
}

/**
 * Libellé lisible et classe badge d'un statut de réservation.
 *
 * @return array{label: string, class: string}
 */
function statutReservationBadge(string $statut): array
{
    return match ($statut) {
        'en_attente' => ['label' => 'En attente', 'class' => 'badge-gold'],
        'confirmee'  => ['label' => 'Confirmée', 'class' => 'badge-green'],
        'terminee'   => ['label' => 'Terminée', 'class' => 'badge-dark'],
        'annulee'    => ['label' => 'Annulée', 'class' => 'badge-muted'],
        default      => ['label' => ucfirst($statut), 'class' => 'badge-muted'],
    };
}

/**
 * Enregistre un message flash (success, error, warning, info).
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Récupère et vide les messages flash.
 *
 * @return array<int, array{type: string, message: string}>
 */
function pullFlashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/**
 * Retourne l'utilisateur connecté ou null.
 *
 * @return array<string, mixed>|null
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Indique si l'utilisateur courant est administrateur.
 */
function isAdmin(): bool
{
    $user = currentUser();
    return $user !== null && ($user['role'] ?? '') === 'admin';
}

/**
 * Indique si la route courante correspond à la page passée (classe active menu).
 */
function isActivePage(string|array $pages): bool
{
    $current = isset($_GET['page']) && $_GET['page'] !== '' ? (string) $_GET['page'] : 'accueil';
    if (is_array($pages)) {
        return in_array($current, $pages, true);
    }
    return $current === $pages;
}

/**
 * Génère un slug propre à partir d'une chaîne française.
 */
function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $map = [
        'à' => 'a', 'â' => 'a', 'ä' => 'a', 'ç' => 'c',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ÿ' => 'y',
        'œ' => 'oe', 'æ' => 'ae',
    ];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? $text;
    return trim($text, '-') ?: 'element';
}

/**
 * Lit un paramètre global depuis la table `parametres` (avec fallback).
 */
function getParametre(string $cle, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $stmt = Database::getConnection()->query('SELECT cle, valeur FROM parametres');
            foreach ($stmt->fetchAll() as $row) {
                $cache[$row['cle']] = $row['valeur'];
            }
        } catch (Throwable) {
            // Silencieux si la table n'est pas encore importée
        }
    }
    return $cache[$cle] ?? $default;
}
