<?php
session_start();
// 1. SÉCURITÉ
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
$database = new Database();
$db = $database->getConnection();

// 2. RÉCUPÉRATION DU PRODUIT
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: list.php');
    exit;
}
$id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    die("Produit introuvable.");
}

// 3. RÉCUPÉRATION DES LISTES (Catégories et Fournisseurs)
$categories = $db->query("SELECT id, nom FROM categories ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
$fournisseurs = $db->query("SELECT id, nom FROM suppliers ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

// 4. TRAITEMENT DE LA MISE À JOUR (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prixAchat = $_POST['prixAchat'];
    $prixVente = $_POST['prixVente'];
    $categoryId = $_POST['categoryId'];
    $supplierId = $_POST['supplierId'];

    $sql = "UPDATE products SET nom = ?, description = ?, prixAchat = ?, prixVente = ?, categoryId = ?, supplierId = ? WHERE id = ?";
    $updateStmt = $db->prepare($sql);
    
    if ($updateStmt->execute([$nom, $description, $prixAchat, $prixVente, $categoryId, $supplierId, $id])) {
        header("Location: list.php?success=1");
        exit;
    } else {
        $error = "Erreur lors de la mise à jour.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Produit</title>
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
        <a href="/gestion_de_stock/Vue/produits/list.php" class="active">Produits</a>
        <a href="/gestion_de_stock/Vue/ventes/list.php">Ventes</a>
        <a href="/gestion_de_stock/Vue/fournisseur/list.php">Fournisseurs</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <a href="list.php" class="text-decoration-none text-muted mb-4 d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour au catalogue
        </a>

        <div class="mb-4">
            <h2 class="fw-bold">Modifier l'article</h2>
            <p class="text-muted">Modification de : <strong><?= htmlspecialchars($produit['nom']) ?></strong></p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-white p-5 rounded-4 shadow-sm border" style="max-width: 800px;">
            <form action="edit.php?id=<?= $id ?>" method="post">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Nom du produit</label>
                        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($produit['nom']) ?>" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($produit['description']) ?></textarea>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prix d'Achat (MAD)</label>
                        <input type="number" step="0.01" name="prixAchat" class="form-control" value="<?= htmlspecialchars($produit['prixAchat']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prix de Vente (MAD)</label>
                        <input type="number" step="0.01" name="prixVente" class="form-control" value="<?= htmlspecialchars($produit['prixVente']) ?>" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Catégorie</label>
                        <select name="categoryId" class="form-select" required>
                            <option value="">Sélectionner une catégorie</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $produit['categoryId']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Fournisseur</label>
                        <select name="supplierId" class="form-select" required>
                            <option value="">Sélectionner un fournisseur</option>
                            <?php foreach ($fournisseurs as $sup): ?>
                                <option value="<?= $sup['id'] ?>" <?= ($sup['id'] == $produit['supplierId']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sup['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="text-end mt-5">
                    <a href="list.php" class="btn btn-light px-4 border me-2">Annuler</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>