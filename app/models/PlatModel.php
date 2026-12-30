<?php
/**
 * D05 (Benchinech) : Modèle de gestion des plats (CRUD admin & catalogue public).
 */

class PlatModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retourne uniquement les plats disponibles des catégories actives (menu public).
     */
    public function getAvailable(?string $categorieSlug = null, ?string $recherche = null): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug, c.ordre AS categorie_ordre
                FROM plats p
                INNER JOIN categories c ON c.id = p.categorie_id
                WHERE p.disponible = 1 AND c.active = 1';
        $params = [];

        if ($categorieSlug !== null && $categorieSlug !== '' && $categorieSlug !== 'toutes') {
            $sql .= ' AND c.slug = :slug';
            $params['slug'] = $categorieSlug;
        }

        if ($recherche !== null && trim($recherche) !== '') {
            $sql .= ' AND (p.nom LIKE :q OR p.description_courte LIKE :q2)';
            $term = '%' . trim($recherche) . '%';
            $params['q']  = $term;
            $params['q2'] = $term;
        }

        $sql .= ' ORDER BY c.ordre ASC, p.est_signature DESC, p.nom ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Retourne les plats signatures disponibles pour la page d'accueil.
     */
    public function getSignatures(int $limit = 4): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
             FROM plats p
             INNER JOIN categories c ON c.id = p.categorie_id
             WHERE p.disponible = 1 AND c.active = 1 AND p.est_signature = 1
             ORDER BY c.ordre ASC, p.id ASC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Liste complète des plats pour l'espace administrateur.
     */
    public function getAllAdmin(?int $categorieId = null, ?string $recherche = null): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom
                FROM plats p
                INNER JOIN categories c ON c.id = p.categorie_id
                WHERE 1=1';
        $params = [];

        if ($categorieId !== null && $categorieId > 0) {
            $sql .= ' AND p.categorie_id = :cat';
            $params['cat'] = $categorieId;
        }
        if ($recherche !== null && trim($recherche) !== '') {
            $sql .= ' AND p.nom LIKE :q';
            $params['q'] = '%' . trim($recherche) . '%';
        }

        $sql .= ' ORDER BY c.ordre ASC, p.nom ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id, bool $availableOnly = false): ?array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
                FROM plats p
                INNER JOIN categories c ON c.id = p.categorie_id
                WHERE p.id = :id';
        if ($availableOnly) {
            $sql .= ' AND p.disponible = 1 AND c.active = 1';
        }
        $sql .= ' LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByIds(array $ids): array
    {
        $cleanIds = array_values(array_filter(array_map('intval', $ids), static fn (int $i) => $i > 0));
        if (empty($cleanIds)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nom AS categorie_nom
             FROM plats p
             INNER JOIN categories c ON c.id = p.categorie_id
             WHERE p.id IN ($placeholders) AND p.disponible = 1 AND c.active = 1"
        );
        $stmt->execute($cleanIds);
        $byId = [];
        foreach ($stmt->fetchAll() as $row) {
            $byId[(int) $row['id']] = $row;
        }
        return $byId;
    }

    public function create(array $data): int
    {
        $slug = $this->uniqueSlug($data['nom']);
        $stmt = $this->db->prepare(
            'INSERT INTO plats (categorie_id, nom, slug, description_courte, description, prix, image, allergenes, est_signature, disponible)
             VALUES (:categorie_id, :nom, :slug, :description_courte, :description, :prix, :image, :allergenes, :est_signature, :disponible)'
        );
        $stmt->execute([
            'categorie_id'       => (int) $data['categorie_id'],
            'nom'                => trim($data['nom']),
            'slug'               => $slug,
            'description_courte' => trim($data['description_courte']),
            'description'        => trim($data['description']),
            'prix'               => Validator::normalizePrice($data['prix']),
            'image'              => $data['image'] ?: null,
            'allergenes'         => trim($data['allergenes'] ?? '') ?: null,
            'est_signature'      => !empty($data['est_signature']) ? 1 : 0,
            'disponible'         => !empty($data['disponible']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $slug = $this->uniqueSlug($data['nom'], $id);
        $stmt = $this->db->prepare(
            'UPDATE plats
             SET categorie_id = :categorie_id, nom = :nom, slug = :slug,
                 description_courte = :description_courte, description = :description,
                 prix = :prix, image = :image, allergenes = :allergenes,
                 est_signature = :est_signature, disponible = :disponible
             WHERE id = :id'
        );
        return $stmt->execute([
            'id'                 => $id,
            'categorie_id'       => (int) $data['categorie_id'],
            'nom'                => trim($data['nom']),
            'slug'               => $slug,
            'description_courte' => trim($data['description_courte']),
            'description'        => trim($data['description']),
            'prix'               => Validator::normalizePrice($data['prix']),
            'image'              => $data['image'] ?: null,
            'allergenes'         => trim($data['allergenes'] ?? '') ?: null,
            'est_signature'      => !empty($data['est_signature']) ? 1 : 0,
            'disponible'         => !empty($data['disponible']) ? 1 : 0,
        ]);
    }

    public function toggleDisponible(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE plats SET disponible = IF(disponible = 1, 0, 1) WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM plats WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function uniqueSlug(string $nom, ?int $excludeId = null): string
    {
        $base = slugify($nom);
        $slug = $base;
        $i = 1;
        while (true) {
            if ($excludeId !== null) {
                $stmt = $this->db->prepare('SELECT id FROM plats WHERE slug = :slug AND id != :id LIMIT 1');
                $stmt->execute(['slug' => $slug, 'id' => $excludeId]);
            } else {
                $stmt = $this->db->prepare('SELECT id FROM plats WHERE slug = :slug LIMIT 1');
                $stmt->execute(['slug' => $slug]);
            }
            if (!$stmt->fetchColumn()) {
                return $slug;
            }
            $i++;
            $slug = $base . '-' . $i;
        }
    }
}
