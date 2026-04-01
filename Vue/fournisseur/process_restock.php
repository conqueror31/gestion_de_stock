<?php
session_start();
require_once "../../Modèle/Database.php";
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pId = $_POST['productId'];
    $ajout = $_POST['ajout'];
    $supplierId = $_SESSION['user']['id'];

    try {
        $db->beginTransaction();
        
        // Update stock
        $sql = "UPDATE stocks SET quantite = quantite + ? WHERE productId = ?";
        $db->prepare($sql)->execute([$ajout, $pId]);

        // Optionnel : Loguer la livraison (si table deliveries existe)
        // $db->prepare("INSERT INTO deliveries (productId, supplierId, quantite) VALUES (?, ?, ?)")->execute([$pId, $supplierId, $ajout]);

        $db->commit();
        header('Location: index.php?success=1');
    } catch (Exception $e) {
        $db->rollBack();
        die("Erreur : " . $e->getMessage());
    }
}