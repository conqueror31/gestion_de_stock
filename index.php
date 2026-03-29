<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: /gestion_de_stock/Vue/auth/login.php');
    exit;
}

$role = strtolower(trim($_SESSION['user']['role'] ?? ''));

if (isset($_GET['action'])) {
    require_once 'Contrôleur/ProduitController.php';

    try {
        $db = new PDO("mysql:host=localhost;dbname=gestion_de_stock;charset=utf8", "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }

    $produitController = new ProduitController($db);
    $action = $_GET['action'];

    switch ($action) {
        case 'produits':
            $produitController->index();
            break;
        case 'ajouter':
            $produitController->ajouter();
            break;
        case 'modifier':
            if (isset($_GET['id'])) {
                $produitController->modifier($_GET['id']);
            } else {
                header("Location: index.php?action=produits");
            }
            break;
        case 'supprimer':
            if (isset($_GET['id'])) {
                $produitController->supprimer($_GET['id']);
            } else {
                header("Location: index.php?action=produits");
            }
            break;
        default:
            echo "<h1>Erreur 404 : La page demandée n'existe pas.</h1>";
            echo "<a href='index.php?action=produits'>Retourner au catalogue</a>";
            break;
    }
    exit;
}

if ($role === 'admin') {
    header('Location: /gestion_de_stock/Vue/dashboard/admin.php');
    exit;
}

if (in_array($role, ['seller', 'vendeur'], true)) {
    header('Location: /gestion_de_stock/Vue/caisse.php');
    exit;
}

if (in_array($role, ['supplier', 'fournisseur'], true)) {
    header('Location: /gestion_de_stock/index.php?action=produits');
    exit;
}

header('Location: /gestion_de_stock/Vue/auth/login.php');
exit;
?>

