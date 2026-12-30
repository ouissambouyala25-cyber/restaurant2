<?php
/**
 * D09 (Benchinech) : Modèle de gestion des horaires d'ouverture et des créneaux de réservation.
 */

class HoraireModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getHoraires(): array
    {
        return $this->db->query('SELECT * FROM horaires_ouverture ORDER BY jour_semaine ASC')->fetchAll();
    }

    public function getHoraireByJour(int $jourSemaine): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM horaires_ouverture WHERE jour_semaine = :jour LIMIT 1');
        $stmt->execute(['jour' => $jourSemaine]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateHoraire(int $jourSemaine, array $data): bool
    {
        $estFerme = !empty($data['est_ferme']) ? 1 : 0;
        $stmt = $this->db->prepare(
            'UPDATE horaires_ouverture
             SET est_ferme = :est_ferme,
                 midi_ouverture = :midi_ouv,
                 midi_fermeture = :midi_fer,
                 soir_ouverture = :soir_ouv,
                 soir_fermeture = :soir_fer
             WHERE jour_semaine = :jour'
        );
        return $stmt->execute([
            'jour'       => $jourSemaine,
            'est_ferme'  => $estFerme,
            'midi_ouv'   => $estFerme ? null : ($data['midi_ouverture'] ?: null),
            'midi_fer'   => $estFerme ? null : ($data['midi_fermeture'] ?: null),
            'soir_ouv'   => $estFerme ? null : ($data['soir_ouverture'] ?: null),
            'soir_fer'   => $estFerme ? null : ($data['soir_fermeture'] ?: null),
        ]);
    }

    public function getCreneaux(bool $actifsUniquement = false): array
    {
        $sql = 'SELECT * FROM creneaux';
        if ($actifsUniquement) {
            $sql .= ' WHERE actif = 1';
        }
        $sql .= ' ORDER BY service ASC, heure ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findCreneauById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM creneaux WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function creneauExists(string $service, string $heure, ?int $excludeId = null): bool
    {
        $h = strlen($heure) === 5 ? $heure . ':00' : $heure;
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM creneaux WHERE service = :s AND heure = :h AND id != :id LIMIT 1');
            $stmt->execute(['s' => $service, 'h' => $h, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM creneaux WHERE service = :s AND heure = :h LIMIT 1');
            $stmt->execute(['s' => $service, 'h' => $h]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function createCreneau(string $service, string $heure, bool $actif = true): int
    {
        $h = strlen($heure) === 5 ? $heure . ':00' : $heure;
        $stmt = $this->db->prepare('INSERT INTO creneaux (service, heure, actif) VALUES (:s, :h, :a)');
        $stmt->execute(['s' => $service, 'h' => $h, 'a' => $actif ? 1 : 0]);
        return (int) $this->db->lastInsertId();
    }

    public function updateCreneau(int $id, string $service, string $heure, bool $actif): bool
    {
        $h = strlen($heure) === 5 ? $heure . ':00' : $heure;
        $stmt = $this->db->prepare('UPDATE creneaux SET service = :s, heure = :h, actif = :a WHERE id = :id');
        return $stmt->execute(['id' => $id, 's' => $service, 'h' => $h, 'a' => $actif ? 1 : 0]);
    }

    public function toggleCreneau(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE creneaux SET actif = IF(actif = 1, 0, 1) WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function deleteCreneau(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM creneaux WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Retourne les créneaux actifs autorisés pour une date précise selon les horaires du jour.
     */
    public function getCreneauxPourDate(string $date): array
    {
        $ts = strtotime($date);
        if ($ts === false) {
            return [];
        }
        $jour = (int) date('N', $ts);
        $horaire = $this->getHoraireByJour($jour);
        if (!$horaire || !empty($horaire['est_ferme'])) {
            return [];
        }

        $creneaux = $this->getCreneaux(true);
        $res = [];
        foreach ($creneaux as $c) {
            if ($c['service'] === 'midi' && !empty($horaire['midi_ouverture']) && !empty($horaire['midi_fermeture'])) {
                if ($c['heure'] >= $horaire['midi_ouverture'] && $c['heure'] < $horaire['midi_fermeture']) {
                    $res[] = $c;
                }
            }
            if ($c['service'] === 'soir' && !empty($horaire['soir_ouverture']) && !empty($horaire['soir_fermeture'])) {
                if ($c['heure'] >= $horaire['soir_ouverture'] && $c['heure'] < $horaire['soir_fermeture']) {
                    $res[] = $c;
                }
            }
        }
        return $res;
    }
}
