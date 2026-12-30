<?php
/**
 * D13 (Benchinech) : Modèle de gestion du panier de commande en session.
 * Les prix sont systématiquement recalculés depuis la base de données pour éviter toute falsification.
 */

class PanierModel
{
    private const SESSION_KEY = 'panier';
    private PlatModel $platModel;

    public function __construct()
    {
        $this->platModel = new PlatModel();
        if (!isset($_SESSION[self::SESSION_KEY]) || !is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    public function ajouter(int $platId, int $quantite = 1): bool
    {
        $plat = $this->platModel->findById($platId, true);
        if (!$plat) {
            return false;
        }
        $qty = max(1, min(30, $quantite));
        $actuel = (int) ($_SESSION[self::SESSION_KEY][$platId] ?? 0);
        $_SESSION[self::SESSION_KEY][$platId] = min(30, $actuel + $qty);
        return true;
    }

    public function definirQuantite(int $platId, int $quantite): void
    {
        if ($quantite <= 0) {
            unset($_SESSION[self::SESSION_KEY][$platId]);
            return;
        }
        if ($this->platModel->findById($platId, true)) {
            $_SESSION[self::SESSION_KEY][$platId] = min(30, $quantite);
        }
    }

    public function supprimer(int $platId): void
    {
        unset($_SESSION[self::SESSION_KEY][$platId]);
    }

    public function vider(): void
    {
        $_SESSION[self::SESSION_KEY] = [];
    }

    public function estVide(): bool
    {
        return empty($this->getDetails()['items']);
    }

    /**
     * Retourne les lignes détaillées du panier avec prix vérifiés en base et total calculé.
     *
     * @return array{items: array<int, array<string, mixed>>, sous_total: float, nb_articles: int}
     */
    public function getDetails(): array
    {
        $raw = $_SESSION[self::SESSION_KEY] ?? [];
        if (empty($raw)) {
            return ['items' => [], 'sous_total' => 0.0, 'nb_articles' => 0];
        }

        $plats = $this->platModel->findByIds(array_keys($raw));
        $items = [];
        $sousTotal = 0.0;
        $nbArticles = 0;

        foreach ($raw as $platId => $qty) {
            $id = (int) $platId;
            $q = max(0, (int) $qty);
            if ($q === 0 || !isset($plats[$id])) {
                // Retire silencieusement un plat devenu indisponible ou supprimé
                unset($_SESSION[self::SESSION_KEY][$id]);
                continue;
            }
            $plat = $plats[$id];
            $prix = (float) $plat['prix'];
            $ligneTotal = round($prix * $q, 2);

            $items[] = [
                'plat'        => $plat,
                'quantite'    => $q,
                'prix'        => $prix,
                'sous_total'  => $ligneTotal,
            ];
            $sousTotal += $ligneTotal;
            $nbArticles += $q;
        }

        return [
            'items'       => $items,
            'sous_total'  => round($sousTotal, 2),
            'nb_articles' => $nbArticles,
        ];
    }
}
