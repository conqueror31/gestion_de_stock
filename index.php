<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /gestion_de_stock/Vue/auth/login.php');
    exit;
}

$role = $_SESSION['user']['role'];
$action = $_GET['action'] ?? '';

// Si on veut ajouter un produit (Action demandée par le bouton vert)
if ($action === 'ajouter' && ($role === 'supplier' || $role === 'fournisseur')) {
    // 🌟 CORRECTION ICI : Utilisation de __DIR__ pour un chemin absolu et blindé
    $cheminFormulaire = __DIR__ . '/Vue/fournisseur/form.php';
    
    if (file_exists($cheminFormulaire)) {
        require_once $cheminFormulaire;
    } else {
        die("Erreur critique : Le fichier form.php est introuvable à l'emplacement : " . $cheminFormulaire);
    }
    exit;
}

// Sinon, redirection classique vers les accueils
if ($role === 'admin') {
    header('Location: /gestion_de_stock/Vue/dashboard/admin.php');
} elseif ($role === 'seller') {
    header('Location: /gestion_de_stock/Vue/vendeurs/index.php');
} elseif ($role === 'supplier' || $role === 'fournisseur') {
    header('Location: /gestion_de_stock/Vue/fournisseur/index.php');
}
exit;