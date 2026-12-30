<?php
/**
 * D12 / D18 (Bouyala) : Modèle de gestion des réservations (création, confirmation, annulation, admin).
 */

class ReservationModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO reservations
             (numero_confirmation, utilisateur_id, table_id, date_reservation, heure_reservation,
              nb_personnes, nom_client, email_client, telephone_client, commentaire, statut)
             VALUES
             (:numero, :utilisateur_id, :table_id, :date_res, :heure_res,
              :nb, :nom, :email, :tel, :commentaire, :statut)'
        );
        $stmt->execute([
            'numero'         => $data['numero_confirmation'],
            'utilisateur_id' => $data['utilisateur_id'] ?: null,
            'table_id'       => $data['table_id'] ?: null,
            'date_res'       => $data['date_reservation'],
            'heure_res'      => strlen($data['heure_reservation']) === 5 ? $data['heure_reservation'] . ':00' : $data['heure_reservation'],
            'nb'             => (int) $data['nb_personnes'],
            'nom'            => trim($data['nom_client']),
            'email'          => mb_strtolower(trim($data['email_client'])),
            'tel'            => trim($data['telephone_client']),
            'commentaire'    => trim($data['commentaire'] ?? '') ?: null,
            'statut'         => $data['statut'] ?? 'confirmee',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findByNumero(string $numero): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, t.numero AS table_numero, t.nom AS table_nom, t.zone AS table_zone
             FROM reservations r
             LEFT JOIN tables_restaurant t ON t.id = r.table_id
             WHERE r.numero_confirmation = :numero
             LIMIT 1'
        );
        $stmt->execute(['numero' => strtoupper(trim($numero))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, t.numero AS table_numero, t.nom AS table_nom, t.zone AS table_zone
             FROM reservations r
             LEFT JOIN tables_restaurant t ON t.id = r.table_id
             WHERE r.id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByUser(int $userId, ?string $email = null): array
    {
        if ($email) {
            $stmt = $this->db->prepare(
                'SELECT r.*, t.numero AS table_numero, t.nom AS table_nom
                 FROM reservations r
                 LEFT JOIN tables_restaurant t ON t.id = r.table_id
                 WHERE r.utilisateur_id = :uid OR r.email_client = :email
                 ORDER BY r.date_reservation DESC, r.heure_reservation DESC'
            );
            $stmt->execute(['uid' => $userId, 'email' => mb_strtolower(trim($email))]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT r.*, t.numero AS table_numero, t.nom AS table_nom
                 FROM reservations r
                 LEFT JOIN tables_restaurant t ON t.id = r.table_id
                 WHERE r.utilisateur_id = :uid
                 ORDER BY r.date_reservation DESC, r.heure_reservation DESC'
            );
            $stmt->execute(['uid' => $userId]);
        }
        return $stmt->fetchAll();
    }

    public function getAllAdmin(?string $statut = null, ?string $date = null, ?string $recherche = null): array
    {
        $sql = 'SELECT r.*, t.numero AS table_numero, t.nom AS table_nom, t.capacite AS table_capacite
                FROM reservations r
                LEFT JOIN tables_restaurant t ON t.id = r.table_id
                WHERE 1=1';
        $params = [];

        if ($statut !== null && $statut !== '' && $statut !== 'tous') {
            $sql .= ' AND r.statut = :statut';
            $params['statut'] = $statut;
        }
        if ($date !== null && $date !== '' && Validator::date($date)) {
            $sql .= ' AND r.date_reservation = :date_res';
            $params['date_res'] = $date;
        }
        if ($recherche !== null && trim($recherche) !== '') {
            $sql .= ' AND (r.numero_confirmation LIKE :q OR r.nom_client LIKE :q2 OR r.email_client LIKE :q3)';
            $term = '%' . trim($recherche) . '%';
            $params['q']  = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
        }

        $sql .= ' ORDER BY r.date_reservation DESC, r.heure_reservation DESC, r.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function annuler(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE reservations SET statut = 'annulee' WHERE id = :id AND statut IN ('en_attente', 'confirmee')"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function updateStatut(int $id, string $statut): bool
    {
        $stmt = $this->db->prepare('UPDATE reservations SET statut = :statut WHERE id = :id');
        return $stmt->execute(['id' => $id, 'statut' => $statut]);
    }

    public function updateTable(int $id, ?int $tableId): bool
    {
        $stmt = $this->db->prepare('UPDATE reservations SET table_id = :table_id WHERE id = :id');
        return $stmt->execute(['id' => $id, 'table_id' => $tableId ?: null]);
    }
}
