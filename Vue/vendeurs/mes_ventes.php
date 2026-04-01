<?php
session_start();
// Sécurité : Seul un vendeur (ou un admin) peut voir ça
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'seller' && $_SESSION['user']['role'] !== 'admin')) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

// On récupère l'ID du vendeur actuellement connecté
$sellerId = $_SESSION['user']['id'];

// On récupère UNIQUEMENT les ventes de ce vendeur précis
$sql = "SELECT * FROM sales WHERE sellerId = ? ORDER BY dateVente DESC";
$stmt = $db->prepare($sql);
$stmt->execute([$sellerId]);
$ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Ventes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; overflow-x: hidden; }
        
        /* La même mini-barre latérale que la caisse */
        .sidebar { width: 90px; height: 100vh; background-color: #1e293b; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; align-items: center; padding-top: 20px; z-index: 1000; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar a { color: #cbd5e1; font-size: 1.5rem; padding: 20px 0; text-decoration: none; width: 100%; text-align: center; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #334155; color: white; border-left: 4px solid #0d6efd; }
        
        .main-content { margin-left: 90px; padding: 40px; min-height: 100vh; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <a href="index.php" title="Retour à la Caisse"><i class="bi bi-cart-check"></i></a>
        <a href="mes_ventes.php" class="active" title="Mes Ventes"><i class="bi bi-receipt"></i></a>
        <div style="flex-grow: 1;"></div>
        <a href="/gestion_de_stock/Controleur/AuthController.php?action=logout" class="text-danger" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
    </div>

    <div class="main-content">
        <div class="mb-5">
            <h2 class="fw-bold m-0">Historique de mes ventes</h2>
            <p class="text-muted">Consultez tous les tickets que vous avez encaissés.</p>
        </div>
        
        <div class="bg-white p-4 rounded-4 shadow-sm border">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>N° Ticket</th>
                        <th>Date & Heure</th>
                        <th>Montant TTC</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ventes)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-receipt fs-1 d-block mb-3"></i>Vous n'avez pas encore réalisé de ventes.</td></tr>
                    <?php else: ?>
                        <?php foreach ($ventes as $v): ?>
                        <tr>
                            <td><strong>#<?= htmlspecialchars($v['id']) ?></strong></td>
                            <td>
                                <i class="bi bi-clock text-muted me-2"></i>
                                <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($v['dateVente']))) ?>
                            </td>
                            <td class="fw-bold text-primary"><?= number_format($v['totalTTC'], 2, ',', ' ') ?> MAD</td>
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