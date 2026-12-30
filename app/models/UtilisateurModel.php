<?php
/**
 * D03 / D16 (Bouyala) : Modèle de gestion des utilisateurs (authentification et profil client).
 */

class UtilisateurModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nom, prenom, email, telephone, adresse, role, actif, cree_le, modifie_le
             FROM utilisateurs WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM utilisateurs WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => mb_strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO utilisateurs (nom, prenom, email, telephone, adresse, mot_de_passe_hash, role, actif)
             VALUES (:nom, :prenom, :email, :telephone, :adresse, :hash, :role, 1)'
        );
        $stmt->execute([
            'nom'       => trim($data['nom']),
            'prenom'    => trim($data['prenom']),
            'email'     => mb_strtolower(trim($data['email'])),
            'telephone' => trim($data['telephone'] ?? '') ?: null,
            'adresse'   => trim($data['adresse'] ?? '') ?: null,
            'hash'      => password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
            'role'      => 'client', // L'inscription publique crée toujours un rôle client
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateurs
             SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone, adresse = :adresse
             WHERE id = :id'
        );
        return $stmt->execute([
            'id'        => $id,
            'nom'       => trim($data['nom']),
            'prenom'    => trim($data['prenom']),
            'email'     => mb_strtolower(trim($data['email'])),
            'telephone' => trim($data['telephone'] ?? '') ?: null,
            'adresse'   => trim($data['adresse'] ?? '') ?: null,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateurs SET mot_de_passe_hash = :hash WHERE id = :id'
        );
        return $stmt->execute([
            'id'   => $id,
            'hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
    }

    public function verifyPassword(int $id, string $password): bool
    {
        $stmt = $this->db->prepare('SELECT mot_de_passe_hash FROM utilisateurs WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $hash = $stmt->fetchColumn();
        return is_string($hash) && password_verify($password, $hash);
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM utilisateurs WHERE email = :email AND id != :id LIMIT 1');
            $stmt->execute(['email' => mb_strtolower(trim($email)), 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM utilisateurs WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => mb_strtolower(trim($email))]);
        }
        return (bool) $stmt->fetchColumn();
    }
}
