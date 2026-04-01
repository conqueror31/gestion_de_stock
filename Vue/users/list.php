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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        .sidebar{ width: 225px; height: 100%; background-color: #1e293b; position: fixed; top: 0; left: 0; padding-top: 20px; }
        .titre-sidebar{ color: white; text-align: center; font-size: large; font-weight: bold; margin-bottom: 20px; }
        .sidebar a{ color: #cbd5e1; display: block; padding: 15px 25px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active{ background-color: #334155; color: white; }
        .discobutt{ bottom: 5%; position: absolute; width: 100%; }
        .main-content { margin-left: 225px; padding: 40px; background-color: #f8fafc; min-height: 100vh; }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <div class="titre-sidebar">Gestion Stock</div>
        <a href="/gestion_de_stock/Vue/dashboard/admin.php">Tableau de bord</a>
        <a href="#" class="active">Utilisateurs</a>
        <a href="/gestion_de_stock/Vue/ventes/list.php">Ventes</a>
        <a href="/gestion_de_stock/Vue/fournisseur/list.php">Fournisseurs</a>
        <a href="/gestion_de_stock/Vue/produits/list.php">Produits</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Liste des utilisateurs</h2>
                <p class="text-muted">Gérez les accès de votre personnel.</p>
            </div>
            <a href="create.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-person-plus-fill me-2"></i> Ajouter un utilisateur
            </a>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm border">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Détails</th>
                        <th>Date d'ajout</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $User): ?>
                    <tr>
                        <td><strong>#<?= htmlspecialchars($User->getId()) ?></strong></td>
                        <td><?= htmlspecialchars($User->getNom() . " " . $User->getPrenom()) ?></td>
                        <td><?= htmlspecialchars($User->getEmail()) ?></td>
                        <td>
                            <?php if($User->getRole() == 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php elseif($User->getRole() == 'seller'): ?>
                                <span class="badge bg-success">Vendeur</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Fournisseur</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                if($User->getRole() == "seller"){
                                    echo '<span class="text-muted"><i class="bi bi-shop me-1"></i> ' . htmlspecialchars($User->getCaisse() ?? '') . '</span>';
                                } elseif($User->getRole() == "supplier"){
                                    echo '<span class="text-muted"><i class="bi bi-truck me-1"></i> ID F.' . htmlspecialchars($User->getSupplierId() ?? '') . '</span>';
                                } else {
                                    echo '<span class="text-muted">-</span>';
                                }
                            ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($User->getCreatedAt())) ?></td>
                        <td class="text-end">
                            <a href="edit.php?id=<?= $User->getId() ?>" class="btn btn-sm btn-outline-secondary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete.php?id=<?= $User->getId() ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>