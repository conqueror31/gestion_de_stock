<?php
session_start();

// 1. SÉCURITÉ
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

// 2. SUPPRESSION
if (isset($_GET['id']) && !empty($_GET['id'])) {
    require_once "../../Modèle/Database.php";
    $db = (new Database())->getConnection();
    
    $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$id])) {
        // Redirection en cas de succès
        header("Location: list.php");
        exit;
    } else {
        echo "Erreur lors de la suppression du produit.";
    }
} else {
    // Redirection si aucun ID n'est fourni
    header("Location: list.php");
    exit;
}