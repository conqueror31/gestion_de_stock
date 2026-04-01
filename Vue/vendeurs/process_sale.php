<?php
session_start();

// 1. SÉCURITÉ : Vérifier que c'est bien un vendeur ou un admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'seller' && $_SESSION['user']['role'] !== 'admin')) {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

// Vérifier qu'on a bien reçu des données du panier
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['cart_data'])) {
    header('Location: index.php?error=empty_cart');
    exit;
}

require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

// 2. RÉCUPÉRATION DES DONNÉES
$cart = json_decode($_POST['cart_data'], true);
$sellerId = $_SESSION['user']['id'];
$totalTTC = 0;

// Par mesure de sécurité, on recalcule le total TTC côté serveur (on ne fait jamais confiance à 100% au Javascript)
foreach ($cart as $productId => $item) {
    $totalTTC += $item['prix'] * $item['quantite'];
}

try {
    // 3. DÉBUT DE LA TRANSACTION SQL
    $db->beginTransaction();

    // ÉTAPE A : Enregistrer la commande globale dans `sales`
    $sqlSale = "INSERT INTO sales (sellerId, totalTTC, status) VALUES (?, ?, 'Payé')";
    $stmtSale = $db->prepare($sqlSale);
    $stmtSale->execute([$sellerId, $totalTTC]);
    
    // On récupère l'ID du ticket de caisse qui vient d'être généré
    $saleId = $db->lastInsertId();

    // On prépare les requêtes pour les lignes de commande et le stock
    $sqlItem = "INSERT INTO sale_items (saleId, productId, quantite, prixUnitaire) VALUES (?, ?, ?, ?)";
    $stmtItem = $db->prepare($sqlItem);

    $sqlStock = "UPDATE stocks SET quantite = quantite - ?, updatedAt = CURRENT_TIMESTAMP WHERE productId = ?";
    $stmtStock = $db->prepare($sqlStock);

    // ÉTAPE B & C : Boucler sur chaque article du panier
    foreach ($cart as $productId => $item) {
        $quantiteAchetee = $item['quantite'];
        $prixUnitaire = $item['prix'];

        // B. Insérer le détail de l'article dans `sale_items`
        $stmtItem->execute([$saleId, $productId, $quantiteAchetee, $prixUnitaire]);

        // C. Décrémenter la quantité dans la table `stocks`
        $stmtStock->execute([$quantiteAchetee, $productId]);
    }

    // 4. VALIDATION DE LA TRANSACTION
    // Si on arrive ici sans erreur, on valide définitivement toutes les requêtes d'un coup !
    $db->commit();

    // On redirige le vendeur vers la caisse avec un message de succès
    header('Location: index.php?success=1');
    exit;

} catch (Exception $e) {
    // 5. EN CAS D'ERREUR (ex: rupture de stock imprévue, bug base de données)
    // On annule TOUT ce qui a été fait depuis $db->beginTransaction()
    $db->rollBack();
    die("Erreur critique lors de la validation de la vente : " . $e->getMessage());
}