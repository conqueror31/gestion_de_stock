<?php
session_start();
// 1. SÉCURITÉ : Seul l'admin accède à la modification
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";

$database = new Database();
$db = $database->getConnection();

// 2. RÉCUPÉRATION DU FOURNISSEUR ACTUEL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: list.php');
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM suppliers WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$supplier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$supplier) {
    die("Fournisseur introuvable.");
}

// 3. TRAITEMENT DE LA MISE À JOUR (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $sql = "UPDATE suppliers SET nom = ?, contact = ?, email = ?, telephone = ? WHERE id = ?";
    $updateStmt = $db->prepare($sql);
    
    if ($updateStmt->execute([$nom, $contact, $email, $telephone, $id])) {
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
    <title>Modifier le Fournisseur</title>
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
        <a href="#">Ventes</a>
        <a href="/gestion_de_stock/Vue/fournisseur/list.php" class="active">Fournisseurs</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <a href="list.php" class="text-decoration-none text-muted mb-4 d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour à la liste
        </a>

        <div class="mb-4">
            <h2 class="fw-bold">Modifier le partenaire</h2>
            <p class="text-muted">Modification des coordonnées de <strong><?= htmlspecialchars($supplier['nom']) ?></strong>.</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-white p-5 rounded-4 shadow-sm border" style="max-width: 700px;">
            <form action="edit.php?id=<?= $id ?>" method="post">
                <div class="mb-4">
                    <label class="form-label fw-bold">Nom de l'entreprise</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($supplier['nom']) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Nom du contact principal</label>
                    <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($supplier['contact']) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($supplier['email']) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($supplier['telephone']) ?>" required>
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