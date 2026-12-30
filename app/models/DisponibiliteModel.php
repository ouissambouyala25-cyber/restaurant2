<?php
/**
 * D11 (Benchinech) : Modèle de vérification de la disponibilité des tables.
 * Vérifie que le jour est ouvert, que le créneau est actif et qu'une table active
 * de capacité suffisante est libre sur la fenêtre de durée configurée (90 min par défaut).
 */

class DisponibiliteModel
{
    private PDO $db;
    private HoraireModel $horaireModel;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->horaireModel = new HoraireModel();
    }

    /**
     * Retourne toutes les tables actives compatibles et libres pour la date, l'heure et les couverts.
     */
    public function getTablesDisponibles(string $date, string $heure, int $nbPersonnes, ?int $excludeReservationId = null): array
    {
        if (!Validator::date($date) || !Validator::time($heure) || $nbPersonnes < 1) {
            return [];
        }

        $heureSql = strlen($heure) === 5 ? $heure . ':00' : $heure;

        // 1. Vérifier que le restaurant est ouvert ce jour et que le créneau est valide
        $creneauxJour = $this->horaireModel->getCreneauxPourDate($date);
        $creneauValide = false;
        foreach ($creneauxJour as $c) {
            if ($c['heure'] === $heureSql) {
                $creneauValide = true;
                break;
            }
        }
        if (!$creneauValide) {
            return [];
        }

        // 2. Fenêtre d'occupation (ex: 90 minutes)
        $dureeMin = max(30, (int) getParametre('duree_reservation_min', '90'));
        $debutFenetre = date('H:i:s', strtotime($date . ' ' . $heureSql . ' -' . ($dureeMin - 1) . ' minutes'));
        $finFenetre   = date('H:i:s', strtotime($date . ' ' . $heureSql . ' +' . ($dureeMin - 1) . ' minutes'));

        // 3. Sélectionner les tables actives suffisantes non occupées sur cette fenêtre
        $sql = "SELECT t.*
                FROM tables_restaurant t
                WHERE t.statut = 'active'
                  AND t.capacite >= :nb
                  AND t.id NOT IN (
                      SELECT r.table_id
                      FROM reservations r
                      WHERE r.table_id IS NOT NULL
                        AND r.date_reservation = :date_res
                        AND r.statut IN ('en_attente', 'confirmee')
                        AND r.heure_reservation BETWEEN :debut AND :fin";
        $params = [
            'nb'       => $nbPersonnes,
            'date_res' => $date,
            'debut'    => $debutFenetre,
            'fin'      => $finFenetre,
        ];

        if ($excludeReservationId !== null) {
            $sql .= ' AND r.id != :exclude_id';
            $params['exclude_id'] = $excludeReservationId;
        }

        // On choisit en priorité la plus petite table adaptée (optimisation du plan de salle)
        $sql .= ') ORDER BY t.capacite ASC, t.numero ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Trouve la meilleure table disponible ou null si complet.
     */
    public function trouverTableDisponible(string $date, string $heure, int $nbPersonnes): ?array
    {
        $tables = $this->getTablesDisponibles($date, $heure, $nbPersonnes);
        return $tables[0] ?? null;
    }

    /**
     * Retourne tous les créneaux d'une date avec leur statut de disponibilité pour X personnes.
     */
    public function getCreneauxAvecDisponibilite(string $date, int $nbPersonnes): array
    {
        $creneauxJour = $this->horaireModel->getCreneauxPourDate($date);
        $maintenant = date('Y-m-d H:i:s');
        $result = [];

        foreach ($creneauxJour as $c) {
            $estPasse = ($date . ' ' . $c['heure']) <= $maintenant;
            $tablesLibres = $estPasse ? [] : $this->getTablesDisponibles($date, $c['heure'], $nbPersonnes);
            $result[] = [
                'id'            => (int) $c['id'],
                'service'       => $c['service'],
                'heure'         => substr($c['heure'], 0, 5),
                'heure_sql'     => $c['heure'],
                'disponible'    => !$estPasse && count($tablesLibres) > 0,
                'tables_libres' => count($tablesLibres),
                'passe'         => $estPasse,
            ];
        }

        return $result;
    }
}
