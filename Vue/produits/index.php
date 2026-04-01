<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = strtolower(trim($_SESSION['user']['role'] ?? ''));
if (!isset($_SESSION['user']) || !in_array($role, ['supplier', 'fournisseur'], true)) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

$isSupplier = in_array($role, ['supplier', 'fournisseur'], true);
$loggedUserName = htmlspecialchars(trim(($_SESSION['user']['prenom'] ?? '') . ' ' . ($_SESSION['user']['nom'] ?? '')), ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Stocks - Catalogue</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        
        .alerte-stock { 
            background-color: #ffe6e6; 
            color: #cc0000; 
            font-weight: bold; 
        }
        
        .btn-ajouter { display: inline-block; padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 15px;}
        .actions a { margin-right: 10px; text-decoration: none; color: #007bff; }
        .actions a.supprimer { color: red; }
    </style>
</head>
<body>

    <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:1rem;">
        <div>
            <h2 style="margin:0;">Catalogue des Produits & État des Stocks</h2>
            <p style="margin:4px 0 0; font-size:0.95rem;">Connecté en tant que : <strong><?= $loggedUserName ?></strong></p>
        </div>
        <a href="/gestion_de_stock/Controleur/AuthController.php?action=logout" style="display:inline-block; padding:10px 15px; background:#dc3545; color:#fff; text-decoration:none; border-radius:5px;">Déconnexion</a>
    </div>

    <?php if ($isSupplier): ?>
        <a href="/gestion_de_stock/index.php?action=ajouter" class="btn-ajouter">+ Ajouter un nouveau produit</a>
    <?php endif; ?>

    <form method="GET" action="/gestion_de_stock/index.php" style="margin-bottom: 20px;">
        <input type="hidden" name="action" value="produits">
        <input type="text" name="search" placeholder="Rechercher par nom..." style="padding: 5px;">
        <button type="submit" style="padding: 6px;">Filtrer</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix Vente</th>
                <th>Quantité en Stock</th>
                <th>Seuil d'Alerte</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($produits)): ?>
                
                <?php foreach ($produits as $p): ?>
                    
                    <?php 
                    $quantite = isset($p['quantite']) ? $p['quantite'] : 0;
                    $seuilAlerte = isset($p['seuilAlerte']) ? $p['seuilAlerte'] : 0;

                    $classeAlerte = '';
                    if ($quantite <= $seuilAlerte) {
                        $classeAlerte = 'class="alerte-stock"';
                    }
                    ?>

                    <tr <?= $classeAlerte ?>>
                        <td><?= htmlspecialchars($p['id']) ?></td>
                        <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($p['prixVente']) ?> MAD</td>
                        <td><?= htmlspecialchars($quantite) ?></td>
                        <td><?= htmlspecialchars($seuilAlerte) ?></td>
                        <td class="actions">
                            <?php if ($isSupplier): ?>
                                <a href="/gestion_de_stock/index.php?action=modifier&id=<?= $p['id'] ?>">Modifier</a>
                                <a href="/gestion_de_stock/index.php?action=supprimer&id=<?= $p['id'] ?>" class="supprimer" onclick="return confirm('Supprimer ce produit définitivement ?');">Supprimer</a>
                            <?php else: ?>
                                <span>Accès en lecture seule</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">Le catalogue est vide. Ajoutez un produit !</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
