<?php
require_once __DIR__ . '/Produit.php';

class ProduitManager {
    private $db;

    // Constructeur : récupère la connexion à la base de données
    public function __construct($db) {
        $this->db = $db;
    }

    // ==========================================
    // 1. CREATE : Ajouter un produit
    // ==========================================
    public function ajouterProduit(Produit $produit) {
        $query = "INSERT INTO products (nom, description, prixAchat, prixVente, categoryId, supplierId, quantite, seuilAlerte) 
                  VALUES (:nom, :description, :prixAchat, :prixVente, :categoryId, :supplierId, :quantite, :seuilAlerte)";
        
        $stmt = $this->db->prepare($query);

        // Liaison des valeurs
        $stmt->bindValue(':nom', $produit->getNom());
        $stmt->bindValue(':description', $produit->getDescription());
        $stmt->bindValue(':prixAchat', $produit->getPrixAchat());
        $stmt->bindValue(':prixVente', $produit->getPrixVente());
        $stmt->bindValue(':categoryId', $produit->getCategoryId());
        $stmt->bindValue(':supplierId', $produit->getSupplierId());
        $stmt->bindValue(':quantite', $produit->getQuantite());
        $stmt->bindValue(':seuilAlerte', $produit->getSeuilAlerte());

        return $stmt->execute(); 
    }

    // ==========================================
    // 2. READ : Lire tous les produits (Catalogue)
    // ==========================================
    public function listerTousLesProduits() {
        $query = "SELECT p.*, COALESCE(s.quantite, 0) AS quantite, COALESCE(s.seuilAlerte, 0) AS seuilAlerte
                  FROM products p
                  LEFT JOIN stocks s ON s.productId = p.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

    // ==========================================
    // 3. READ : Lire un seul produit (pour la modification)
    // ==========================================
    public function trouverProduitParId($id) {
        $query = "SELECT p.*, COALESCE(s.quantite, 0) AS quantite, COALESCE(s.seuilAlerte, 0) AS seuilAlerte
                  FROM products p
                  LEFT JOIN stocks s ON s.productId = p.id
                  WHERE p.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // 4. UPDATE : Modifier un produit existant
    // ==========================================
    public function modifierProduit(Produit $produit) {
        $query = "UPDATE products 
                  SET nom = :nom, description = :description, prixAchat = :prixAchat, 
                      prixVente = :prixVente, categoryId = :categoryId, supplierId = :supplierId, 
                      quantite = :quantite, seuilAlerte = :seuilAlerte
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);

        $stmt->bindValue(':id', $produit->getId(), PDO::PARAM_INT);
        $stmt->bindValue(':nom', $produit->getNom());
        $stmt->bindValue(':description', $produit->getDescription());
        $stmt->bindValue(':prixAchat', $produit->getPrixAchat());
        $stmt->bindValue(':prixVente', $produit->getPrixVente());
        $stmt->bindValue(':categoryId', $produit->getCategoryId());
        $stmt->bindValue(':supplierId', $produit->getSupplierId());
        $stmt->bindValue(':quantite', $produit->getQuantite());
        $stmt->bindValue(':seuilAlerte', $produit->getSeuilAlerte());

        return $stmt->execute();
    }

    // ==========================================
    // 5. DELETE : Supprimer un produit
    // ==========================================
    public function supprimerProduit($id) {
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}
?>
