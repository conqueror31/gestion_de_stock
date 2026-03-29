<?php
// Fichier : Contrôleur/SaleController.php

// 1. Démarrer la session en TOUT PREMIER (avant tout affichage)
session_start();

require_once __DIR__ . '/../Modèle/Database.php';
require_once __DIR__ . '/../Modèle/SalesManager.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    http_response_code(401);
    if ($action === 'historique') {
        header('Location: ../Vue/auth/login.php');
    } else {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "Action refusée : Vous devez être connecté pour valider une vente."]);
    }
    exit();
}

$database = new Database();
$db = $database->getConnection();
$saleManager = new SalesManager($db);
$vendeurId = $_SESSION['user']['id'];

switch ($action) {
    case 'historique':
        header('Content-Type: text/html; charset=UTF-8');
        $historique = $saleManager->getHistorique($vendeurId);
        require __DIR__ . '/../Vue/Historique.php';
        exit();

    case 'detailVente':
        header('Content-Type: application/json');
        $saleId = isset($_GET['saleId']) ? intval($_GET['saleId']) : 0;
        if ($saleId <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Identifiant de vente invalide."]);
            exit();
        }

        $details = $saleManager->getSaleDetails($saleId, $vendeurId);
        echo json_encode($details);
        exit();

    case 'valider':
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Méthode non autorisée."]);
            exit();
        }

        $donneesBrutes = file_get_contents("php://input");
        $panier = json_decode($donneesBrutes, true);
        if (empty($panier) || !is_array($panier)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Le panier reçu est vide ou invalide."]);
            exit();
        }

        $resultat = $saleManager->validerVenteTransaction($vendeurId, $panier);
        if ($resultat['success']) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => $resultat['message'],
                "saleId" => $resultat['saleId'] ?? null,
                "total"  => $resultat['total'] ?? null
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $resultat['message']]);
        }
        exit();

    default:
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Action inconnue."]);
        exit();
}
?>
