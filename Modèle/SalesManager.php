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

            // 3. Création de la vente (Adapté à ta table 'ventes')
            $sqlVente = "INSERT INTO ventes (vendeur_id, total_ttc, date_vente) 
                         VALUES (:vendeur_id, :total_ttc, NOW())";
            $stmtVente = $this->pdo->prepare($sqlVente);
            $stmtVente->execute([
                ':vendeur_id' => $sellerId,
                ':total_ttc'  => $totalTTC
            ]);

            $venteId = $this->pdo->lastInsertId();

            // 4. Préparation des requêtes pour les lignes et le stock
            // Adapté à ta table 'lignes_vente'
            $sqlLigne = "INSERT INTO lignes_vente (vente_id, produit_id, quantite, prix_unitaire) 
                         VALUES (:vente_id, :produit_id, :quantite, :prix)";
            $stmtLigne = $this->pdo->prepare($sqlLigne);

            // Adapté à ta colonne 'quantite_stock' dans la table 'produits'
            $sqlStock = "UPDATE produits SET quantite_stock = quantite_stock - :qte 
                         WHERE id = :produit_id AND quantite_stock >= :qte";
            $stmtStock = $this->pdo->prepare($sqlStock);

            // 5. Exécution pour chaque article du panier
            foreach ($panier as $item) {
                $stmtLigne->execute([
                    ':vente_id'   => $venteId,
                    ':produit_id' => $item['id'],
                    ':quantite'   => $item['quantite'],
                    ':prix'       => $item['prix']
                ]);

                $stmtStock->execute([
                    ':qte'        => $item['quantite'],
                    ':produit_id' => $item['id']
                ]);

                if ($stmtStock->rowCount() === 0) {
                    throw new Exception("Stock insuffisant pour le produit ID: " . $item['id']);
                }
            }

            // 6. Validation définitive
            $this->pdo->commit();
            return ["success" => true, "message" => "Transaction réussie !"];

        } catch (Exception $e) {
            // 7. Annulation en cas d'erreur
            $this->pdo->rollBack();
            return ["success" => false, "message" => $e->getMessage()];
        }
    }
}
?>
