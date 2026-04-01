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
    
    $database = new Database();
    $db = $database->getConnection();
    
    $id = $_GET['id'];

    $sql = "DELETE FROM suppliers WHERE id = ?";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$id])) {
        // On retourne à la liste tout de suite après avoir supprimé
        header("Location: list.php");
        exit;
    } else {
        echo "Erreur lors de la suppression.";
    }
} else {
    header("Location: list.php");
    exit;
}