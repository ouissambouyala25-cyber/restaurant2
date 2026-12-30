<?php
/**
 * D07 (Bouyala) : Modèle de gestion des tables du restaurant (CRUD admin).
 */

class TableModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM tables_restaurant';
        if ($activeOnly) {
            $sql .= " WHERE statut = 'active'";
        }
        $sql .= ' ORDER BY zone ASC, capacite ASC, numero ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tables_restaurant WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function numeroExists(string $numero, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM tables_restaurant WHERE numero = :num AND id != :id LIMIT 1');
            $stmt->execute(['num' => trim($numero), 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM tables_restaurant WHERE numero = :num LIMIT 1');
            $stmt->execute(['num' => trim($numero)]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tables_restaurant (numero, nom, capacite, zone, statut, description)
             VALUES (:numero, :nom, :capacite, :zone, :statut, :description)'
        );
        $stmt->execute([
            'numero'      => strtoupper(trim($data['numero'])),
            'nom'         => trim($data['nom']),
            'capacite'    => (int) $data['capacite'],
            'zone'        => $data['zone'],
            'statut'      => $data['statut'],
            'description' => trim($data['description'] ?? '') ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tables_restaurant
             SET numero = :numero, nom = :nom, capacite = :capacite, zone = :zone,
                 statut = :statut, description = :description
             WHERE id = :id'
        );
        return $stmt->execute([
            'id'          => $id,
            'numero'      => strtoupper(trim($data['numero'])),
            'nom'         => trim($data['nom']),
            'capacite'    => (int) $data['capacite'],
            'zone'        => $data['zone'],
            'statut'      => $data['statut'],
            'description' => trim($data['description'] ?? '') ?: null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tables_restaurant WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function getCapaciteTotale(): int
    {
        return (int) $this->db->query("SELECT COALESCE(SUM(capacite), 0) FROM tables_restaurant WHERE statut = 'active'")->fetchColumn();
    }

    public function getMaxCapacite(): int
    {
        return (int) $this->db->query("SELECT COALESCE(MAX(capacite), 0) FROM tables_restaurant WHERE statut = 'active'")->fetchColumn();
    }
}
