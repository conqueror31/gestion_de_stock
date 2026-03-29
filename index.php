<?php
// --- 1. INCLUSIONS DES CONTRÔLEURS ---
// (Vos collègues décommenteront leurs lignes quand ils seront prêts)
// require_once 'Contrôleur/AuthController.php';
// require_once 'Contrôleur/UserController.php';
// require_once 'Contrôleur/SaleController.php';

// Votre contrôleur :
require_once 'Contrôleur/ProduitController.php';

// --- 2. CONNEXION À LA BASE DE DONNÉES (PDO) ---
// Remplacer 'gestion_de_stock' par le vrai nom de votre base si différent
try {
    $db = new PDO("mysql:host=localhost;dbname=gestion_de_stock;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// --- 3. INITIALISATION DES CONTRÔLEURS ---
$produitController = new ProduitController($db);

// --- 4. LE ROUTEUR (Aiguilleur des pages) ---
// On récupère l'action dans l'URL (ex: index.php?action=ajouter)
// Si aucune action n'est demandée, on affiche le catalogue par défaut
$action = isset($_GET['action']) ? $_GET['action'] : 'produits';

switch ($action) {
    
    // ==========================================
    // VOS ROUTES (GESTION DES STOCKS)
    // ==========================================
    case 'produits':
        $produitController->index();
        break;

    case 'ajouter':
        $produitController->ajouter();
        break;

    case 'supprimer':
        if (isset($_GET['id'])) {
            $produitController->supprimer($_GET['id']);
        } else {
            header("Location: index.php?action=produits");
        }
        break;

    // ==========================================
    // ROUTES DE L'ÉQUIPE (À remplir par eux plus tard)
    // ==========================================
    /*
    case 'login':
        // $authController->login();
        break;
    case 'caisse':
        // $saleController->afficherCaisse();
        break;
    */

    // ==========================================
    // PAGE PAR DÉFAUT SI L'URL EST MAUVAISE
    // ==========================================
    default:
        echo "<h1>Erreur 404 : La page demandée n'existe pas.</h1>";
        echo "<a href='index.php?action=produits'>Retourner au catalogue</a>";
        break;
}
?>
