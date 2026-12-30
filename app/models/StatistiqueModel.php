<?php
/**
 * D17 (Benchinech) : Modèle de statistiques pour le tableau de bord administrateur (ventes & recettes).
 */

class StatistiqueModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getKpis(): array
    {
        $kpis = [];

        // Chiffre d'affaires encaissé et total commandes hors annulées
        $rowCa = $this->db->query(
            "SELECT
                COUNT(*) AS nb_commandes,
                COALESCE(SUM(montant_total), 0) AS ca_commandes,
                COALESCE(SUM(CASE WHEN statut_paiement = 'paye' THEN montant_total ELSE 0 END), 0) AS recettes_encaissees,
                COALESCE(SUM(CASE WHEN DATE(cree_le) = CURDATE() THEN montant_total ELSE 0 END), 0) AS ca_jour,
                COALESCE(SUM(CASE WHEN statut IN ('nouvelle', 'en_preparation') THEN 1 ELSE 0 END), 0) AS commandes_en_cours
             FROM commandes
             WHERE statut != 'annulee'"
        )->fetch();

        $kpis['nb_commandes']        = (int) ($rowCa['nb_commandes'] ?? 0);
        $kpis['ca_commandes']        = (float) ($rowCa['ca_commandes'] ?? 0);
        $kpis['recettes_encaissees'] = (float) ($rowCa['recettes_encaissees'] ?? 0);
        $kpis['ca_jour']             = (float) ($rowCa['ca_jour'] ?? 0);
        $kpis['commandes_en_cours']  = (int) ($rowCa['commandes_en_cours'] ?? 0);

        // Réservations
        $rowRes = $this->db->query(
            "SELECT
                COUNT(*) AS nb_reservations,
                COALESCE(SUM(CASE WHEN date_reservation = CURDATE() AND statut IN ('en_attente','confirmee') THEN 1 ELSE 0 END), 0) AS res_jour,
                COALESCE(SUM(CASE WHEN date_reservation >= CURDATE() AND statut IN ('en_attente','confirmee') THEN nb_personnes ELSE 0 END), 0) AS couverts_a_venir
             FROM reservations
             WHERE statut != 'annulee'"
        )->fetch();

        $kpis['nb_reservations'] = (int) ($rowRes['nb_reservations'] ?? 0);
        $kpis['res_jour']        = (int) ($rowRes['res_jour'] ?? 0);
        $kpis['couverts_a_venir'] = (int) ($rowRes['couverts_a_venir'] ?? 0);

        // Carte, tables, clients
        $kpis['nb_plats_dispo'] = (int) $this->db->query('SELECT COUNT(*) FROM plats WHERE disponible = 1')->fetchColumn();
        $kpis['nb_plats_total'] = (int) $this->db->query('SELECT COUNT(*) FROM plats')->fetchColumn();
        $kpis['nb_tables']      = (int) $this->db->query("SELECT COUNT(*) FROM tables_restaurant WHERE statut = 'active'")->fetchColumn();
        $kpis['nb_clients']     = (int) $this->db->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'client'")->fetchColumn();

        return $kpis;
    }

    public function getVentesParJour(int $nbJours = 7): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE(cree_le) AS jour, COUNT(*) AS nb, COALESCE(SUM(montant_total), 0) AS total
             FROM commandes
             WHERE statut != 'annulee' AND cree_le >= DATE_SUB(CURDATE(), INTERVAL :j DAY)
             GROUP BY DATE(cree_le)
             ORDER BY jour ASC"
        );
        $stmt->bindValue(':j', $nbJours - 1, PDO::PARAM_INT);
        $stmt->execute();

        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[$row['jour']] = $row;
        }

        $series = [];
        for ($i = $nbJours - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $series[] = [
                'jour'  => $d,
                'label' => date('d/m', strtotime($d)),
                'nb'    => (int) ($map[$d]['nb'] ?? 0),
                'total' => (float) ($map[$d]['total'] ?? 0),
            ];
        }
        return $series;
    }

    public function getTopPlats(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT cl.nom_plat_snapshot AS nom, SUM(cl.quantite) AS qte_vendue, SUM(cl.sous_total) AS ca
             FROM commande_lignes cl
             INNER JOIN commandes c ON c.id = cl.commande_id
             WHERE c.statut != 'annulee'
             GROUP BY cl.nom_plat_snapshot
             ORDER BY qte_vendue DESC, ca DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDernieresCommandes(int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT * FROM commandes ORDER BY cree_le DESC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProchainesReservations(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, t.numero AS table_numero, t.nom AS table_nom
             FROM reservations r
             LEFT JOIN tables_restaurant t ON t.id = r.table_id
             WHERE r.date_reservation >= CURDATE() AND r.statut IN ('en_attente', 'confirmee')
             ORDER BY r.date_reservation ASC, r.heure_reservation ASC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
