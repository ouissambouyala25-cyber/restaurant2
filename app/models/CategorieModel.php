<?php
/**
 * D05 (Benchinech) : Modèle de gestion des catégories du menu.
 */

class CategorieModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(bool $activeOnly = false): array
    {
        $sql = 'SELECT c.*, COUNT(p.id) AS nb_plats
                FROM categories c
                LEFT JOIN plats p ON p.categorie_id = c.id';
        if ($activeOnly) {
            $sql .= ' WHERE c.active = 1';
        }
        $sql .= ' GROUP BY c.id ORDER BY c.ordre ASC, c.nom ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function getActiveWithAvailableDishes(): array
    {
        $stmt = $this->db->query(
            'SELECT c.*, COUNT(p.id) AS nb_plats_dispo
             FROM categories c
             LEFT JOIN plats p ON p.categorie_id = c.id AND p.disponible = 1
             WHERE c.active = 1
             GROUP BY c.id
             ORDER BY c.ordre ASC, c.nom ASC'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $slug = $this->uniqueSlug($data['nom']);
        $stmt = $this->db->prepare(
            'INSERT INTO categories (nom, slug, description, ordre, active)
             VALUES (:nom, :slug, :description, :ordre, :active)'
        );
        $stmt->execute([
            'nom'         => trim($data['nom']),
            'slug'        => $slug,
            'description' => trim($data['description'] ?? '') ?: null,
            'ordre'       => (int) ($data['ordre'] ?? 0),
            'active'      => !empty($data['active']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $slug = $this->uniqueSlug($data['nom'], $id);
        $stmt = $this->db->prepare(
            'UPDATE categories
             SET nom = :nom, slug = :slug, description = :description, ordre = :ordre, active = :active
             WHERE id = :id'
        );
        return $stmt->execute([
            'id'          => $id,
            'nom'         => trim($data['nom']),
            'slug'        => $slug,
            'description' => trim($data['description'] ?? '') ?: null,
            'ordre'       => (int) ($data['ordre'] ?? 0),
            'active'      => !empty($data['active']) ? 1 : 0,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM plats WHERE categorie_id = :id');
        $stmt->execute(['id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false; // Impossible de supprimer une catégorie contenant encore des plats
        }
        $del = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $del->execute(['id' => $id]);
    }

    private function uniqueSlug(string $nom, ?int $excludeId = null): string
    {
        $base = slugify($nom);
        $slug = $base;
        $i = 1;
        while (true) {
            if ($excludeId !== null) {
                $stmt = $this->db->prepare('SELECT id FROM categories WHERE slug = :slug AND id != :id LIMIT 1');
                $stmt->execute(['slug' => $slug, 'id' => $excludeId]);
            } else {
                $stmt = $this->db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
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
