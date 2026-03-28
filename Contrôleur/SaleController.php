<?php
// Fichier : Contrôleur/SaleController.php

// 1. Démarrer la session en TOUT PREMIER (avant tout affichage)
session_start();

header('Content-Type: application/json');
require_once '../Modèle/Database.php';
require_once '../Modèle/SalesManager.php';

// 2. SÉCURITÉ : Vérifier que l'utilisateur est bien connecté
if (!isset($_SESSION['user_id'])) {
    // Code 401 = Non autorisé
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Action refusée : Vous devez être connecté pour valider une vente."]);
    exit(); // On arrête le script ici
}

$donneesBrutes = file_get_contents("php://input");
$panier = json_decode($donneesBrutes, true);

if (!empty($panier) && is_array($panier)) {

    // 3. Récupération sécurisée de l'ID depuis le serveur
    $vendeurId = $_SESSION['user_id'];

    $database = new Database();
    $db = $database->getConnection();

    $saleManager = new SalesManager($db);
    $resultat = $saleManager->validerVenteTransaction($vendeurId, $panier);

    if ($resultat['success']) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => $resultat['message']]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => $resultat['message']]);
    }

} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Le panier reçu est vide ou invalide."]);
}
?>
