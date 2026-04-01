<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = strtolower(trim($_SESSION['user']['role'] ?? ''));
if (!isset($_SESSION['user']) || !in_array($role, ['supplier', 'fournisseur'], true)) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

// 🚀 --- LE MOTEUR : TRAITEMENT DE L'AJOUT EN BASE DE DONNÉES --- 🚀
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . "/../../Modèle/Database.php";
    $db = (new Database())->getConnection();

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prixAchat = $_POST['prixAchat'];
    $prixVente = $_POST['prixVente'];
    $categoryId = $_POST['categoryId'];
    $supplierId = $_POST['supplierId'];
    $quantite = $_POST['quantite'];
    $seuilAlerte = $_POST['seuilAlerte'];

    try {
        // On sécurise l'opération : on fait les deux insertions en même temps
        $db->beginTransaction();

        // 1. On crée le produit
        $sqlProd = "INSERT INTO products (nom, description, prixAchat, prixVente, categoryId, supplierId) VALUES (?, ?, ?, ?, ?, ?)";
        $db->prepare($sqlProd)->execute([$nom, $description, $prixAchat, $prixVente, $categoryId, $supplierId]);
        
        // 2. On récupère l'ID du produit qu'on vient tout juste de créer
        $nouveauProduitId = $db->lastInsertId();

        // 3. On lui crée son stock de départ
        $sqlStock = "INSERT INTO stocks (productId, quantite, seuilAlerte) VALUES (?, ?, ?)";
        $db->prepare($sqlStock)->execute([$nouveauProduitId, $quantite, $seuilAlerte]);

        // Si tout est bon, on valide !
        $db->commit();

        // On renvoie le fournisseur vers son catalogue
        header('Location: /gestion_de_stock/Vue/fournisseur/index.php');
        exit;

    } catch (Exception $e) {
        $db->rollBack();
        $error = "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
}
// -------------------------------------------------------------------

$product = $product ?? [];
$isEdit = !empty($product['id']);
$formAction = $isEdit
    ? '/gestion_de_stock/index.php?action=modifier&id=' . intval($product['id'])
    : '/gestion_de_stock/index.php?action=ajouter';

$name = htmlspecialchars($product['nom'] ?? '', ENT_QUOTES);
$description = htmlspecialchars($product['description'] ?? '', ENT_QUOTES);
$prixAchat = htmlspecialchars($product['prixAchat'] ?? '', ENT_QUOTES);
$prixVente = htmlspecialchars($product['prixVente'] ?? '', ENT_QUOTES);
$categoryId = htmlspecialchars($product['categoryId'] ?? '', ENT_QUOTES);
$supplierId = htmlspecialchars($product['supplierId'] ?? '', ENT_QUOTES);
$quantite = htmlspecialchars($product['quantite'] ?? '', ENT_QUOTES);
$seuilAlerte = htmlspecialchars($product['seuilAlerte'] ?? '', ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Modifier un Produit' : 'Ajouter un Produit' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f7f6; }
        .form-container { max-width: 500px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { font-weight: bold; display: block; margin-top: 15px; color: #555; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 12px; background-color: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #059669; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888; }
        .back-link:hover { color: #333; }
        .error-msg { background-color: #fee2e2; color: #dc2626; padding: 10px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #f87171; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2><?= $isEdit ? '✏️ Modifier le produit' : '➕ Ajouter un produit' ?></h2>

        <?php if (isset($error)): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <form action="<?= $formAction ?>" method="POST">
            
            <label for="nom">Nom du produit :</label>
            <input type="text" id="nom" name="nom" required placeholder="Ex: Ordinateur Portable" value="<?= $name ?>">

            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="3" placeholder="Détails du produit..."><?= $description ?></textarea>

            <label for="prixAchat">Prix d'Achat (MAD) :</label>
            <input type="number" step="0.01" id="prixAchat" name="prixAchat" required value="<?= $prixAchat ?>">

            <label for="prixVente">Prix de Vente (MAD) :</label>
            <input type="number" step="0.01" id="prixVente" name="prixVente" required value="<?= $prixVente ?>">

            <label for="categoryId">ID de la Catégorie :</label>
            <input type="number" id="categoryId" name="categoryId" required placeholder="Ex: 1" value="<?= $categoryId ?>">

            <label for="supplierId">ID du Fournisseur :</label>
            <input type="number" id="supplierId" name="supplierId" required placeholder="Ex: 2" value="<?= $supplierId ?>">

            <label for="quantite">Quantité initiale en stock :</label>
            <input type="number" id="quantite" name="quantite" required placeholder="Ex: 50" value="<?= $quantite ?>">

            <label for="seuilAlerte">Seuil d'alerte (Stock bas) :</label>
            <input type="number" id="seuilAlerte" name="seuilAlerte" required placeholder="Ex: 5" value="<?= $seuilAlerte ?>">

            <button type="submit">Enregistrer le produit</button>
            
            <a href="/gestion_de_stock/Vue/fournisseur/index.php" class="back-link">← Retour au catalogue</a>
        </form>
    </div>

</body>
</html>