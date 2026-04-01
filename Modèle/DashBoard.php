<?php
// Fichier : Modèle/DashboardManager.php

class DashboardManager {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // 1. Calcul du Chiffre d'Affaires Total
    public function getChiffreAffairesTotal() {
        $sql = "SELECT SUM(totalTTC) AS chiffre_affaires FROM sales";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultat['chiffre_affaires'] ? $resultat['chiffre_affaires'] : 0;
    }

    // 2. Nombre total de ventes réalisées
    public function getNombreVentesTotal() {
        $sql = "SELECT COUNT(id) AS nombre_ventes FROM sales";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultat['nombre_ventes'] ? $resultat['nombre_ventes'] : 0;
    }

    // 3. Compter les produits en rupture ou proches du seuil d'alerte
    public function getProduitsAlerteCount() {
        $sql = "SELECT COUNT(id) AS produits_alerte FROM stocks WHERE quantite <= seuilAlerte";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultat['produits_alerte'] ? $resultat['produits_alerte'] : 0;
    }

    // 4. Récupérer les 5 dernières ventes
    public function getDernieresVentes() {
        $sql = "SELECT id, totalTTC, dateVente, status FROM sales ORDER BY dateVente DESC LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>