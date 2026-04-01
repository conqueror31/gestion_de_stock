<?php
session_start();
// Sécurité : Seul l'admin accède à cet historique
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";

$database = new Database();
$db = $database->getConnection();

$sql = "SELECT * FROM sales ORDER BY dateVente DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Ventes</title>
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
        <a href="/gestion_de_stock/Vue/ventes/list.php" class="active">Ventes</a>
        <a href="/gestion_de_stock/Vue/fournisseur/list.php">Fournisseurs</a>
        <a href="/gestion_de_stock/Vue/produits/list.php">Produits</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Historique des Ventes</h2>
                <p class="text-muted">Consultez l'ensemble des transactions réalisées en caisse.</p>
            </div>
            <a href="export.php" class="btn btn-outline-primary px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-file-earmark-excel me-2"></i> Exporter en CSV
            </a>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm border">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>N° Ticket</th>
                        <th>Vendeur (ID)</th>
                        <th>Date & Heure</th>
                        <th>Montant TTC</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ventes)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucune vente n'a encore été enregistrée.</td></tr>
                    <?php else: ?>
                        <?php foreach ($ventes as $v): ?>
                        <tr>
                            <td><strong>#<?= htmlspecialchars($v['id']) ?></strong></td>
                            
                            <td><span class="badge bg-secondary">Vendeur #<?= htmlspecialchars($v['sellerId']) ?></span></td>
                            
                            <td>
                                <i class="bi bi-calendar2-day text-muted me-2"></i>
                                <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($v['dateVente']))) ?>
                            </td>
                            
                            <td class="fw-bold text-primary">
                                <?= number_format($v['totalTTC'], 2, ',', ' ') ?> MAD
                            </td>
                            
                            <td>
                                <?php if(isset($v['status']) && strtolower($v['status']) == 'annulé'): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger">Annulé</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success">Payé</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>