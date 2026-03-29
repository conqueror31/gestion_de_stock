<?php
class SalesManager {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function validerVenteTransaction($sellerId, $panier) {
        try {
            // 1. Démarrage de la transaction SQL
            $this->pdo->beginTransaction();

            // 2. Calcul du total TTC
            $totalTTC = 0;
            foreach ($panier as $item) {
                $totalTTC += ($item['prix'] * $item['quantite']);
            }

            // 3. Création de la vente dans la table 'sales'
            $sqlVente = "INSERT INTO sales (sellerId, totalTTC, dateVente, status) 
                         VALUES (:sellerId, :totalTTC, NOW(), 'validee')";
            $stmtVente = $this->pdo->prepare($sqlVente);
            $stmtVente->execute([
                ':sellerId' => $sellerId,
                ':totalTTC' => $totalTTC
            ]);

            $saleId = $this->pdo->lastInsertId();

            // 4. Préparation des requêtes pour les lignes et le stock
            $sqlLigne = "INSERT INTO sale_items (saleId, productId, quantite, prixUnitaire) 
                         VALUES (:saleId, :productId, :quantite, :prixUnitaire)";
            $stmtLigne = $this->pdo->prepare($sqlLigne);

            $sqlStock = "UPDATE stocks SET quantite = quantite - :qte 
                         WHERE productId = :productId AND quantite >= :qte";
            $stmtStock = $this->pdo->prepare($sqlStock);

            foreach ($panier as $item) {
                $stmtLigne->execute([
                    ':saleId'      => $saleId,
                    ':productId'   => $item['id'],
                    ':quantite'    => $item['quantite'],
                    ':prixUnitaire'=> $item['prix']
                ]);

                $stmtStock->execute([
                    ':qte'        => $item['quantite'],
                    ':productId'  => $item['id']
                ]);

                if ($stmtStock->rowCount() === 0) {
                    throw new Exception("Stock insuffisant pour le produit ID: " . $item['id']);
                }
            }

            $this->pdo->commit();
            return [
                "success" => true,
                "message" => "Transaction réussie !",
                "saleId"  => $saleId,
                "total"   => $totalTTC
            ];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ["success" => false, "message" => $e->getMessage()];
        }
    }

    public function getHistorique($sellerId) {
        $sql = "SELECT v.id,
                       v.dateVente,
                       v.totalTTC,
                       v.status,
                       COALESCE(SUM(l.quantite), 0) AS nbArticles
                FROM sales v
                LEFT JOIN sale_items l ON l.saleId = v.id
                WHERE v.sellerId = :sellerId
                GROUP BY v.id, v.dateVente, v.totalTTC, v.status
                ORDER BY v.dateVente DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':sellerId' => $sellerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSaleDetails($saleId, $sellerId) {
        $sql = "SELECT p.nom AS produit,
                       l.quantite,
                       l.prixUnitaire,
                       (l.quantite * l.prixUnitaire) AS sousTotal
                FROM sale_items l
                INNER JOIN sales v ON v.id = l.saleId
                INNER JOIN products p ON p.id = l.productId
                WHERE l.saleId = :saleId
                  AND v.sellerId = :sellerId";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':saleId'   => $saleId,
            ':sellerId' => $sellerId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
