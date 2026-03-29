<?php
session_start();

$role = strtolower(trim($_SESSION['user']['role'] ?? ''));
if (!isset($_SESSION['user']) || $role !== 'supplier') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

header('Location: /gestion_de_stock/index.php?action=produits');
exit;
