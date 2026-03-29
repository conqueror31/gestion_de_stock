<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: ../auth/warning.html');
    exit;
}

require "../../Modèle/Administrateur.php";
require "../../Modèle/Database.php";

$database = new Database();
$pdo = $database->getConnection();
$admin = new Administrateur(0, "", "", "", "admin", "", "", []);

if ($admin->delete($pdo, $_GET['id'])) {
    header("Location: list.php");
    exit;
}

echo "Erreur lors de la suppression de l'utilisateur.";
?>