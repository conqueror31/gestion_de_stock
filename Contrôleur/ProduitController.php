<?php
// On inclut les modèles dont on a besoin
require_once 'Modèle/Produit.php';
require_once 'Modèle/ProduitManager.php';

class ProduitController {
    private $produitManager;

    // Le constructeur initialise le Manager avec la connexion à la base de données
    public function __construct($db) {
        $this->produitManager = new ProduitManager($db);
    }

    // ==========================================
    // 1. Afficher le catalogue (Liste des produits)
    // ==========================================
    public function index() {
        // On demande au Manager de récupérer tous les produits
        $produits = $this->produitManager->listerTousLesProduits();
        
        // On charge la vue HTML qui va afficher ce tableau (fichier qu'on va créer après)
        require 'Vue/produits/index.php'; 
    }

    // ==========================================
    // 2. Ajouter un produit (Traitement du formulaire)
    // ==========================================
    public function ajouter() {
        // Si le formulaire a été soumis (méthode POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // On récupère les données tapées par l'utilisateur dans le formulaire HTML
            $nom = $_POST['nom'];
            $description = $_POST['description'];
            $prixAchat = $_POST['prixAchat'];
            $prixVente = $_POST['prixVente'];
            $categoryId = $_POST['categoryId'];
            $supplierId = $_POST['supplierId'];
            $quantite = $_POST['quantite'];
            $seuilAlerte = $_POST['seuilAlerte'];
            
            // On instancie un nouvel objet Produit 
            $nouveauProduit = new Produit(null, $nom, $description, $prixAchat, $prixVente, $categoryId, $supplierId, $quantite, $seuilAlerte, null);
            
            // On demande au Manager de l'enregistrer dans la base
            if ($this->produitManager->ajouterProduit($nouveauProduit)) {
                header("Location: index.php?action=produits"); 
                exit;
            }
        }
        
        require 'Vue/produits/form.php';
    }

    // ==========================================
    // 3. Modifier un produit
    // ==========================================
    public function modifier($id) {
        $produit = $this->produitManager->trouverProduitParId($id);
        if (!$produit) {
            header('Location: index.php?action=produits');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'];
            $description = $_POST['description'];
            $prixAchat = $_POST['prixAchat'];
            $prixVente = $_POST['prixVente'];
            $categoryId = $_POST['categoryId'];
            $supplierId = $_POST['supplierId'];
            $quantite = $_POST['quantite'];
            $seuilAlerte = $_POST['seuilAlerte'];

            $produitModifie = new Produit($id, $nom, $description, $prixAchat, $prixVente, $categoryId, $supplierId, $quantite, $seuilAlerte, $produit['createdAt'] ?? null);
            if ($this->produitManager->modifierProduit($produitModifie)) {
                header('Location: index.php?action=produits');
                exit;
            }
        }

        require 'Vue/produits/form.php';
    }

    // ==========================================
    // 4. Supprimer un produit
    // ==========================================
    public function supprimer($id) {
        // On demande au Manager de supprimer le produit avec cet ID
        $this->produitManager->supprimerProduit($id);
        
        // On redirige vers le catalogue pour voir la liste mise à jour
        header("Location: index.php?action=produits");
        exit;
    }
}
?>
