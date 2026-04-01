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

// 2. RÉCUPÉRATION DES VENTES
$sql = "SELECT * FROM sales ORDER BY dateVente DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. EN-TÊTES HTTP POUR FORCER LE TÉLÉCHARGEMENT
header('Content-Type: text/csv; charset=utf-8');
// Le nom du fichier inclura la date du jour
header('Content-Disposition: attachment; filename="historique_ventes_' . date('Y-m-d') . '.csv"');

// 4. CRÉATION DU FICHIER
// On ouvre la sortie standard de PHP
$output = fopen('php://output', 'w');

// Petite astuce (BOM) pour qu'Excel lise correctement les accents (é, à, etc.)
fputs($output, $bom =(chr(0xEF) . chr(0xBB) . chr(0xBF)));

// On écrit la première ligne (les titres des colonnes)
// On utilise le point-virgule ';' car Excel en France/Maroc le préfère à la virgule
fputcsv($output, ['N° Ticket', 'ID Vendeur', 'Date & Heure', 'Montant TTC (MAD)', 'Statut'], ';');

// 5. REMPLISSAGE AVEC LES DONNÉES DE LA BASE
foreach ($ventes as $v) {
    $ligne = [
        $v['id'],
        $v['sellerId'],
        $v['dateVente'],
        number_format($v['totalTTC'], 2, ',', ''), // On enlève les espaces pour éviter les bugs dans Excel
        $v['status']
    ];
    // On écrit la ligne dans le fichier
    fputcsv($output, $ligne, ';');
}

// 6. FERMETURE
fclose($output);
exit;
