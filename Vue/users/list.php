<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require "../../Modèle/Administrateur.php";
require "../../Modèle/Database.php";

$database = new Database();
$pdo = $database->getConnection();
$admin = new Administrateur(0, "", "", "", "admin", "", "", []);
$users = $admin->getAll($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des utilsateurs</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Liste des utilisateurs</h2>
    <a href="create.php">Ajouter un utilisateure</a>
    <table>
        <tr>
            <th>id</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Role</th>
            <th>mot de passe</th>
            <th>Created at</th>
            <th>caisse</th>
            <th>SupplierId</th>
        </tr>
        <?php foreach ($users as $User): ?>
        <tr>
            <td><?= htmlspecialchars($User->getId()) ?></td>
                <td><?= htmlspecialchars($User->getNom()) ?></td>
                <td><?= htmlspecialchars($User->getPrenom()) ?></td>
                <td><?= htmlspecialchars($User->getEmail()) ?></td>
                <td><?= htmlspecialchars($User->getRole()) ?></td>
                <td><?= htmlspecialchars($User->getPassword()) ?></td>
                <td><?= $User->getCreatedAt() ?></td>
                <?php
if($User->getRole()=="seller"){
           echo "<td>".htmlspecialchars($User->getCaisse())."</td>";
}
else{
    echo "<td> NULL</td>";
}
if($User->getRole()=="supplier"){
            echo "<td>".htmlspecialchars($User->getSupplierId())."</td>";
        }
else{
    echo "<td> NULL</td>";
}
        ?>
            <td><a href="edit.php?id=<?= $User->getId() ?>">Edit</a></td>
            <td><a href="delete.php?id=<?= $User->getId() ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
          
         

