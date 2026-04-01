<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION['user'])) {
    header('Location: /gestion_de_stock/Vue/auth/login.php');
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/warning.html");
    exit;
}

require_once '../../Modèle/Database.php'; 
require_once '../../Modèle/DashBoard.php';

$database = new Database();
$db = $database->getConnection();

$dashboardManager = new DashboardManager($db);
$chiffreAffaires = $dashboardManager->getChiffreAffairesTotal();
$nombreVentes = $dashboardManager->getNombreVentesTotal();
$produitsAlerte = $dashboardManager->getProduitsAlerteCount();
$dernieresVentes = $dashboardManager->getDernieresVentes();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tableau de Bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<!--
<body>
    <h1>Bienvenue <?= htmlspecialchars($_SESSION['user']['prenom']) ?> !</h1>
    <p>Vous êtes connecté en tant qu'administrateur.</p>
    <ul>
        <a href="/gestion_de_stock/Vue/users/list.php"><li>Gérer les utilisateurs</li></a>
        <li>Gérer les ventes</li>
        <li>Gérer les fournisseurs</li>
    </ul>
    <form action="/gestion_de_stock/Controleur/AuthController.php" method="post">
        <input type="hidden" name="action" value="logout">
        <button type="submit">Déconnexion</button>
    </form>
</body>
-->
<body>
    <div class="sidebar">
        <div class="titre-sidebar">
            Gestion Stock
        </div>
        <a href="#" class="active">Tableau de bord</a>
        <a href="/gestion_de_stock/Vue/users/list.php">Utilisateurs</a>
        <a href="/gestion_de_stock/Vue/ventes/list.php">Ventes</a>
        <a href="/gestion_de_stock/Vue/fournisseur/list.php">Fournisseurs</a>
        <a href="/gestion_de_stock/Vue/produits/list.php">Produits</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        
        <div class="header-content mb-5">
            <h2 class="fw-bold">Tableau de bord</h2>
            <p class="text-muted">Rebonjour, <?= htmlspecialchars($_SESSION['user']['prenom']) ?> !</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="bi bi-cash-coin icon-stat text-primary"></i>
                    <div>
                        <span class="text-muted small">Chiffre d'Affaires</span>
                        <h3 class="mb-0 fw-bold"><?= number_format($chiffreAffaires, 2, ',', ' ') ?> MAD</h3>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="bi bi-cart-check icon-stat text-success"></i>
                    <div>
                        <span class="text-muted small">Ventes réalisées</span>
                        <h3 class="mb-0 fw-bold"><?= $nombreVentes ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="bi bi-exclamation-triangle icon-stat text-danger"></i>
                    <div>
                        <span class="text-muted small">Produits en alerte</span>
                        <h3 class="mb-0 fw-bold text-danger"><?= $produitsAlerte ?></h3>
                    </div>
                </div>
            </div>
        </div> <div class="row mt-5">
            <div class="col-12">
                <div class="bg-white p-4 rounded-4 shadow-sm border">
                    <h4 class="fw-bold mb-4">Dernières ventes</h4>
                    
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID Vente</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dernieresVentes)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Aucune vente enregistrée pour le moment.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dernieresVentes as $vente): ?>
                                    <tr>
                                        <td><strong>#<?= htmlspecialchars($vente['id']) ?></strong></td>
                                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($vente['dateVente']))) ?></td>
                                        <td class="fw-bold"><?= number_format($vente['totalTTC'], 2, ',', ' ') ?> MAD</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success border border-success">
                                                <?= htmlspecialchars($vente['status'] ?? 'Payé') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> 
    </div> 

    <style>
        .sidebar{
            width: 225px;
            height: 100%;
            background-color: #1e293b;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }

        .titre-sidebar{
            color: white;
            text-align: center;
            font-size: large;
            font-weight: bold;
        }

        .sidebar a{
            color: #cbd5e1;
            display: block; /* Le lien prend toute la largeur de la barre */
            padding: 15px 25px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #334155; 
            color: white;
        }
        .discobutt{
            bottom: 5%;
            position: absolute;
            width: 100%;
        }

        /* On décale tout vers la droite pour ne pas être sous la sidebar */
    .main-content {
        margin-left: 225px; 
        padding: 40px;
        background-color: #f8fafc;
        min-height: 100vh;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 20px;
        border: 1px solid #e2e8f0;
    }

    .icon-stat {
        font-size: 2.5rem;
        opacity: 0.8;
    }

    /* On enlève le soulignement moche des liens de la sidebar au passage */
    .sidebar a {
        text-decoration: none;
    }

    </style>
</body>
</html>