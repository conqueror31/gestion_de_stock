<?php
session_start();

$role = strtolower(trim($_SESSION['user']['role'] ?? ''));
if (!isset($_SESSION['user']) || !in_array($role, ['seller', 'vendeur'], true)) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

header('Location: /gestion_de_stock/Vue/caisse.php');
exit;


