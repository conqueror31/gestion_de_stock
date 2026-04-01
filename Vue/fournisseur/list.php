<?php
session_start();
// Sécurité : Seul l'admin accède à cette gestion
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";

$database = new Database();
$db = $database->getConnection();

//On récupère les données de la table suppliers
$sql = "SELECT * FROM suppliers ORDER BY nom ASC";
$stmt = $db->prepare($sql);
$stmt->execute();
$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Fournisseurs</title>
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
        <a href="/gestion_de_stock/Vue/users/list.php">Utilisateurs</a>
        <a href="/gestion_de_stock/Vue/ventes/list.php">Ventes</a>
        <a href="/gestion_de_stock/Vue/fournisseur/list.php" class="active">Fournisseurs</a>
        <a href="/gestion_de_stock/Vue/produits/list.php">Produits</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Nos Fournisseurs</h2>
                <p class="text-muted">Gérez vos relations avec vos partenaires commerciaux.</p>
            </div>
            <a href="create.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-plus-circle me-2"></i> Nouveau Fournisseur
            </a>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm border">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Entreprise</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($suppliers)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun fournisseur enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($suppliers as $f): ?>
                        <tr>
                            <td><strong>#<?= $f['id'] ?></strong></td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars($f['nom']) ?></td>
                            <td><?= htmlspecialchars($f['contact']) ?></td>
                            <td><?= htmlspecialchars($f['email']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($f['telephone']) ?></span></td>
                            <td class="text-end">
                                <a href="edit.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-pencil"></i></a>
                                <a href="delete.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce fournisseur ?')"><i class="bi bi-trash"></i></a>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>