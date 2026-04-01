<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = strtolower(trim($_SESSION['user']['role'] ?? ''));
if (!isset($_SESSION['user']) || !in_array($role, ['supplier', 'fournisseur'], true)) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

// Récupération des produits avec leur état de stock
$sql = "SELECT p.id, p.nom, p.prixVente, s.quantite, s.seuilAlerte 
        FROM products p 
        JOIN stocks s ON p.id = s.productId 
        ORDER BY s.quantite ASC";
$stmt = $db->query($sql);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

$loggedUserName = htmlspecialchars(trim(($_SESSION['user']['prenom'] ?? '') . ' ' . ($_SESSION['user']['nom'] ?? '')), ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fournisseur - Gestion des Stocks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; overflow-x: hidden; }
        .sidebar { width: 90px; height: 100vh; background-color: #1e293b; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; align-items: center; padding-top: 20px; z-index: 1000; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar a { color: #cbd5e1; font-size: 1.5rem; padding: 20px 0; text-decoration: none; width: 100%; text-align: center; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #334155; color: white; border-left: 4px solid #10b981; }
        .main-content { margin-left: 90px; padding: 30px; min-height: 100vh; }
        .table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .btn-add { border-radius: 10px; padding: 10px 20px; font-weight: 600; transition: 0.3s; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <a href="index.php" class="active" title="Stock"><i class="bi bi-box-seam"></i></a>
        <a href="historique.php" title="Historique Livraisons"><i class="bi bi-clock-history"></i></a>
        <div style="flex-grow: 1;"></div>
        <a href="/gestion_de_stock/Controleur/AuthController.php?action=logout" class="text-danger" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold m-0 text-dark">Catalogue & Réapprovisionnement</h2>
                <p class="text-muted m-0">Bonjour, <strong><?= $loggedUserName ?></strong></p>
            </div>
            <a href="/gestion_de_stock/index.php?action=ajouter" class="btn btn-success btn-add shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Nouveau Produit
            </a>
        </div>

        <div class="table-container border">
            <table class="table table-hover align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th>Produit</th>
                        <th class="text-center">Stock Actuel</th>
                        <th class="text-center">Seuil</th>
                        <th style="width: 200px;">Ajouter Quantité</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $p): ?>
                    <?php $isLow = ($p['quantite'] <= $p['seuilAlerte']); ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($p['nom']) ?></div>
                            <small class="text-muted">ID: #<?= $p['id'] ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $isLow ? 'bg-danger' : 'bg-success-subtle text-success border border-success' ?> rounded-pill px-3">
                                <?= $p['quantite'] ?> en stock
                            </span>
                        </td>
                        <td class="text-center text-muted"><?= $p['seuilAlerte'] ?></td>
                        <form action="process_restock.php" method="POST">
                            <td>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="bi bi-plus"></i></span>
                                    <input type="number" name="ajout" class="form-control" placeholder="Quantité" min="1" required>
                                </div>
                            </td>
                            <input type="hidden" name="productId" value="<?= $p['id'] ?>">
                            <td class="text-center">
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">Livrer</button>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>