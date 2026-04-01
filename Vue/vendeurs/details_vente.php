<?php
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'seller' && $_SESSION['user']['role'] !== 'admin')) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

$saleId = $_GET['id'] ?? 0;

$sql = "SELECT si.*, p.nom 
        FROM sale_items si 
        JOIN products p ON si.productId = p.id 
        WHERE si.saleId = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$saleId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlSale = "SELECT * FROM sales WHERE id = ?";
$stmtSale = $db->prepare($sqlSale);
$stmtSale->execute([$saleId]);
$sale = $stmtSale->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Détails Vente #<?= $saleId ?></title>
</head>
<body class="p-5">
    <div class="container bg-white p-4 shadow-sm rounded">
        <h4>Détail du Ticket #<?= $saleId ?></h4>
        <hr>
        <table class="table">
            <thead>
                <tr><th>Produit</th><th>Quantité</th><th>Prix Unitaire</th><th>Sous-total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                <tr>
                    <td><?= htmlspecialchars($i['nom']) ?></td>
                    <td><?= $i['quantite'] ?></td>
                    <td><?= number_format($i['prixUnitaire'], 2) ?> MAD</td>
                    <td><?= number_format($i['quantite'] * $i['prixUnitaire'], 2) ?> MAD</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h4 class="text-end">Total : <?= number_format($sale['totalTTC'], 2) ?> MAD</h4>
        <a href="mes_ventes.php" class="btn btn-secondary">Retour</a>
    </div>
</body>
</html>