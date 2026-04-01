<?php
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['supplier', 'fournisseur'])) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

$sql = "SELECT p.nom, s.quantite, s.updatedAt 
        FROM products p 
        JOIN stocks s ON p.id = s.productId 
        ORDER BY s.updatedAt DESC";
$stmt = $db->query($sql);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fournisseur - Historique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; overflow-x: hidden; }
        .sidebar { width: 90px; height: 100vh; background-color: #1e293b; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; align-items: center; padding-top: 20px; z-index: 1000; }
        .sidebar a { color: #cbd5e1; font-size: 1.5rem; padding: 20px 0; text-decoration: none; width: 100%; text-align: center; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #334155; color: white; border-left: 4px solid #10b981; }
        .main-content { margin-left: 90px; padding: 30px; min-height: 100vh; }
        .history-card { background: white; border-radius: 15px; padding: 20px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <a href="index.php" title="Stock"><i class="bi bi-box-seam"></i></a>
        <a href="historique.php" class="active" title="Historique Livraisons"><i class="bi bi-clock-history"></i></a>
        <div style="flex-grow: 1;"></div>
        <a href="/gestion_de_stock/Controleur/AuthController.php?action=logout" class="text-danger" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
    </div>

    <div class="main-content">
        <div class="mb-5">
            <h2 class="fw-bold m-0">Dernières Activités</h2>
            <p class="text-muted">Suivi des dernières mises à jour de stock effectuées.</p>
        </div>

        <div class="history-card shadow-sm">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produit</th>
                        <th>Stock Final</th>
                        <th>Dernière Mise à jour</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $l): ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($l['nom']) ?></td>
                        <td><span class="badge bg-light text-dark border px-3"><?= $l['quantite'] ?> unités</span></td>
                        <td>
                            <i class="bi bi-calendar3 me-2 text-muted"></i>
                            <?= date('d/m/Y à H:i', strtotime($l['updatedAt'])) ?>
                        </td>
                        <td class="text-center">
                            <span class="text-success small fw-bold"><i class="bi bi-check-all me-1"></i>Mis à jour</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>