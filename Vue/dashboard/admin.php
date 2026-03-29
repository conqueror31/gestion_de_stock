<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION['user'])) {
    header('Location: /gestion_de_stock/Controleur/AuthController.php');
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/warning.html");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock</title>
</head>
<body>
    <h1>Bienvenue <?= htmlspecialchars($_SESSION['user']['prenom']) ?> !</h1>
    <p>Vous êtes connecté en tant qu'administrateur.</p>
    <ul>
        <a href="/gestion_de_stock/Vue/users/list.php"><li>Gérer les utilisateurs</li></a>
        <li>Gérer les ventes</li>
        <li>Gérer les fournisseurs</li>
    </ul>
    <form action="/gestion_de_stock/Contrôleur/AuthController.php" method="post">
        <input type="hidden" name="action" value="logout">
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>