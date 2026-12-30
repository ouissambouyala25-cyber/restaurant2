<?php
/**
 * D14 / D15 (Bouyala & Benchinech) : Modèle de gestion des commandes, lignes et paiements.
 */

class CommandeModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Crée une commande complète dans une transaction SQL (commande + lignes + paiement).
     *
     * @param array<int, array<string, mixed>> $items
     */
    public function createWithItems(array $commandeData, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO commandes
                 (numero_confirmation, utilisateur_id, mode_reception, nom_client, email_client,
                  telephone_client, adresse_livraison, heure_souhaitee, commentaire,
                  sous_total, frais_livraison, montant_total, mode_paiement, statut_paiement, statut)
                 VALUES
                 (:numero, :uid, :mode, :nom, :email, :tel, :adresse, :heure, :commentaire,
                  :sous_total, :frais, :total, :mode_paiement, :statut_paiement, :statut)'
            );
            $stmt->execute([
                'numero'          => $commandeData['numero_confirmation'],
                'uid'             => $commandeData['utilisateur_id'] ?: null,
                'mode'            => $commandeData['mode_reception'],
                'nom'             => trim($commandeData['nom_client']),
                'email'           => mb_strtolower(trim($commandeData['email_client'])),
                'tel'             => trim($commandeData['telephone_client']),
                'adresse'         => trim($commandeData['adresse_livraison'] ?? '') ?: null,
                'heure'           => trim($commandeData['heure_souhaitee'] ?? '') ?: null,
                'commentaire'     => trim($commandeData['commentaire'] ?? '') ?: null,
                'sous_total'      => (float) $commandeData['sous_total'],
                'frais'           => (float) $commandeData['frais_livraison'],
                'total'           => (float) $commandeData['montant_total'],
                'mode_paiement'   => $commandeData['mode_paiement'] ?? 'sur_place',
                'statut_paiement' => 'en_attente',
                'statut'          => 'nouvelle',
            ]);
            $commandeId = (int) $this->db->lastInsertId();

            $stmtLigne = $this->db->prepare(
                'INSERT INTO commande_lignes
                 (commande_id, plat_id, nom_plat_snapshot, prix_unitaire, quantite, sous_total)
                 VALUES (:cid, :pid, :nom, :pu, :qte, :st)'
            );
            foreach ($items as $item) {
                $stmtLigne->execute([
                    'cid' => $commandeId,
                    'pid' => (int) $item['plat']['id'],
                    'nom' => $item['plat']['nom'],
                    'pu'  => (float) $item['prix'],
                    'qte' => (int) $item['quantite'],
                    'st'  => (float) $item['sous_total'],
                ]);
            }

            // Enregistrement du paiement associé (D14 / objectif recettes)
            $stmtPay = $this->db->prepare(
                'INSERT INTO paiements (commande_id, montant, mode, statut, reference)
                 VALUES (:cid, :montant, :mode, :statut, :ref)'
            );
            $stmtPay->execute([
                'cid'     => $commandeId,
                'montant' => (float) $commandeData['montant_total'],
                'mode'    => $commandeData['mode_paiement'] ?? 'sur_place',
                'statut'  => 'en_attente',
                'ref'     => 'PAY-' . $commandeData['numero_confirmation'],
            ]);

            $this->db->commit();
            return $commandeId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findByNumero(string $numero): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM commandes WHERE numero_confirmation = :num LIMIT 1');
        $stmt->execute(['num' => strtoupper(trim($numero))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM commandes WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getLignes(int $commandeId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM commande_lignes WHERE commande_id = :cid ORDER BY id ASC');
        $stmt->execute(['cid' => $commandeId]);
        return $stmt->fetchAll();
    }

    public function getByUser(int $userId, ?string $email = null): array
    {
        if ($email) {
            $stmt = $this->db->prepare(
                'SELECT * FROM commandes
                 WHERE utilisateur_id = :uid OR email_client = :email
                 ORDER BY cree_le DESC'
            );
            $stmt->execute(['uid' => $userId, 'email' => mb_strtolower(trim($email))]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT * FROM commandes WHERE utilisateur_id = :uid ORDER BY cree_le DESC'
            );
            $stmt->execute(['uid' => $userId]);
        }
        return $stmt->fetchAll();
    }

    public function getAllAdmin(?string $statut = null, ?string $recherche = null): array
    {
        $sql = 'SELECT c.*, (SELECT COALESCE(SUM(q.quantite), 0) FROM commande_lignes q WHERE q.commande_id = c.id) AS nb_articles
                FROM commandes c WHERE 1=1';
        $params = [];

        if ($statut !== null && $statut !== '' && $statut !== 'toutes') {
            $sql .= ' AND c.statut = :statut';
            $params['statut'] = $statut;
        }
        if ($recherche !== null && trim($recherche) !== '') {
            $sql .= ' AND (c.numero_confirmation LIKE :q OR c.nom_client LIKE :q2 OR c.email_client LIKE :q3)';
            $term = '%' . trim($recherche) . '%';
            $params['q']  = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
        }

        $sql .= ' ORDER BY c.cree_le DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateStatut(int $id, string $statut, ?string $statutPaiement = null): bool
    {
        $this->db->beginTransaction();
        try {
            if ($statutPaiement !== null) {
                $stmt = $this->db->prepare(
                    'UPDATE commandes SET statut = :statut, statut_paiement = :sp WHERE id = :id'
                );
                $stmt->execute(['id' => $id, 'statut' => $statut, 'sp' => $statutPaiement]);

                $stmtPay = $this->db->prepare(
                    'UPDATE paiements
                     SET statut = :sp, paye_le = IF(:sp2 = "paye", NOW(), paye_le)
                     WHERE commande_id = :id'
                );
                $stmtPay->execute(['id' => $id, 'sp' => $statutPaiement, 'sp2' => $statutPaiement]);
            } else {
                $stmt = $this->db->prepare('UPDATE commandes SET statut = :statut WHERE id = :id');
                $stmt->execute(['id' => $id, 'statut' => $statut]);
            }
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
