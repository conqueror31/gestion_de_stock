<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "../../Modèle/Database.php";
    $db = (new Database())->getConnection();
    
    // 🛠️ Insertion dans la table 'suppliers'
    $sql = "INSERT INTO suppliers (nom, contact, email, telephone) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    if ($stmt->execute([$_POST['nom'], $_POST['contact'], $_POST['email'], $_POST['telephone']])) {
        header("Location: list.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Fournisseur</title>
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
        <a href="#" class="active">Fournisseurs</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <a href="list.php" class="text-decoration-none text-muted mb-4 d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour à la liste
        </a>

        <h2 class="fw-bold mb-4">Nouveau Fournisseur</h2>

        <div class="bg-white p-5 rounded-4 shadow-sm border" style="max-width: 700px;">
            <form action="create.php" method="post">
                <div class="mb-4">
                    <label class="form-label fw-bold">Nom de l'entreprise</label>
                    <input type="text" name="nom" class="form-control" placeholder="Ex: Danone Maroc" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Nom du contact</label>
                    <input type="text" name="contact" class="form-control" placeholder="Ex: M. Hassan" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="contact@fournisseur.ma" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" placeholder="06XXXXXXXX" required>
                </div>
                
                <div class="text-end mt-5">
                    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">Enregistrer le fournisseur</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>