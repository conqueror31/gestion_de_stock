<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: ../auth/warning.html');
    exit;
}

require_once "../../Modèle/Database.php";
require_once "../../Modèle/Administrateur.php";
require_once "../../Modèle/Vendeur.php";
require_once "../../Modèle/Fournisseur.php";

$database = new Database();
$pdo = $database->getConnection();

$id = $_GET['id'];

/* =========================
   🔹 Récupération utilisateur
========================= */
$sql = "SELECT * FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Utilisateur introuvable");
}

// TON CODE ORIGINAL DE CRÉATION DES OBJETS
if ($data['role'] === "admin") {
    $permissions = !empty($data['permissions'])
        ? array_filter(array_map('trim', explode(',', $data['permissions'])))
        : [];
    $User = new Administrateur(
        $data['id'],
        $data['nom'],
        $data['prenom'],
        $data['passwordHash'],
        $data['role'],
        $data['createdAt'],
        $data['email'],
        $permissions
    );
} elseif ($data['role'] === "seller") {
    $User = new Vendeur(
        $data['id'],
        $data['nom'],
        $data['prenom'],
        $data['passwordHash'],
        $data['role'],
        $data['createdAt'],
        $data['email'],
        $data['caisse']
        
    );
} else {
    
    $User = new Fournisseur(
        $data['id'],
        $data['nom'],
        $data['prenom'],
        $data['passwordHash'],
        $data['role'],
        $data['createdAt'],
        $data['supplierId'],
        $data['email']
    );
}

/* =========================
   🔹 Traitement POST
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    // mot de passe (optionnel)
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    } else {
        $password = $User->getPassword(); // garder ancien
    }

    $permissions = $_POST['permissions'] ?? [];
    
    // Handle permissions properly
    if (is_string($permissions)) {
        if (strpos($permissions, ',') !== false) {
            $permissions = array_map('trim', explode(",", $permissions));
        } else {
            $permissions = [$permissions];
        }
    }
    
    $permissions = array_filter($permissions);
    
    $caisse = $_POST['caisse'] ?? null;
    $supplierId = $_POST['supplierId'] ?? null;

    $role = $User->getRole();

    // Create the appropriate user object with properly formatted data
    if ($role === "admin") {
        $userToUpdate = new Administrateur($id, $nom, $prenom, $password, $role, date('Y-m-d H:i:s'), $email, array_values($permissions));
    } elseif ($role === "seller") {
        $userToUpdate = new Vendeur($id, $nom, $prenom, $password, $role, date('Y-m-d H:i:s'), $email, $caisse);
    } else {
        $userToUpdate = new Fournisseur($id, $nom, $prenom, $password, $role, date('Y-m-d H:i:s'), $email, $supplierId);
    }

    $admin = new Administrateur(0,"","","","admin","","",[]);

    if ($admin->update($pdo, $id, $role, $userToUpdate)) {
        header("Location: list.php");
        exit;
    } else {
        $erreurUpdate = "Erreur lors de la mise à jour.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un utilisateur</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        .sidebar{ width: 225px; height: 100%; background-color: #1e293b; position: fixed; top: 0; left: 0; padding-top: 20px; }
        .titre-sidebar{ color: white; text-align: center; font-size: large; font-weight: bold; margin-bottom: 20px; }
        .sidebar a{ color: #cbd5e1; display: block; padding: 15px 25px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active{ background-color: #334155; color: white; }
        .discobutt{ bottom: 5%; position: absolute; width: 100%; }
        .main-content { margin-left: 225px; padding: 40px; background-color: #f8fafc; min-height: 100vh; }
        .form-control:focus { border-color: #94a3b8; box-shadow: 0 0 0 0.25rem rgba(148, 163, 184, 0.25); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="titre-sidebar">Gestion Stock</div>
        <a href="/gestion_de_stock/Vue/dashboard/admin.php">Tableau de bord</a>
        <a href="list.php" class="active">Utilisateurs</a>
        <a href="#">Ventes</a>
        <a href="#">Fournisseurs</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
    </div>

    <div class="main-content">
        <a href="list.php" class="text-decoration-none text-muted mb-4 d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour à la liste
        </a>

        <div class="mb-4">
            <h2 class="fw-bold">Modifier l'utilisateur</h2>
            <p class="text-muted">Mise à jour du profil de <?= htmlspecialchars($User->getNom() . " " . $User->getPrenom()) ?>.</p>
        </div>

        <?php if (isset($erreurUpdate)): ?>
            <div class="alert alert-danger"><?= $erreurUpdate ?></div>
        <?php endif; ?>

        <div class="bg-white p-5 rounded-4 shadow-sm border" style="max-width: 800px;">
            <form action="edit.php?id=<?= $User->getId() ?>" method="post">
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nom:</label>
                        <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($User->getNom()) ?>" required>
                    </div>
                    <div class="col-md-6 mt-4 mt-md-0">
                        <label class="form-label fw-bold">Prénom:</label>
                        <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($User->getPrenom()) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Email:</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($User->getEmail()) ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Mot de passe <span class="text-muted fw-normal">(laisser vide pour ne pas modifier)</span>:</label>
                    <input type="password" class="form-control" name="password">
                </div>

                <hr class="my-5 text-muted">

                <div class="mb-4">
                    <label class="form-label fw-bold">Rôle (Non modifiable):</label>
                    <input type="text" class="form-control bg-light" name="role" value="<?= htmlspecialchars($User->getRole()) ?>" readonly>
                </div>

                <?php if($User->getRole() == "admin"): ?>
                    <div class="bg-light p-4 rounded-3 mb-4 border">
                        <label class="form-label fw-bold text-primary">Permissions:</label>
                        <input type="text" class="form-control" name="permissions" value="<?= htmlspecialchars(is_array($User->getPermissions()) ? implode(",", $User->getPermissions()) : $User->getPermissions()) ?>">
                        <small class="text-muted mt-2 d-block"><i class="bi bi-info-circle me-1"></i>Entrez les permissions séparées par des virgules (ex: create_user, edit_product, view_sales)</small>
                    </div>

                <?php elseif($User->getRole() == "seller"): ?>
                    <div class="bg-light p-4 rounded-3 mb-4 border">
                        <label class="form-label fw-bold text-success">Caisse:</label>
                        <input type="text" class="form-control" name="caisse" value="<?= htmlspecialchars($User->getCaisse()) ?>">
                    </div>

                <?php elseif($User->getRole() == "supplier"): ?>
                    <div class="bg-light p-4 rounded-3 mb-4 border">
                        <label class="form-label fw-bold text-warning">Supplier ID:</label>
                        <input type="number" class="form-control" name="supplierId" value="<?= htmlspecialchars($User->getSupplierId()) ?>">
                    </div>
                <?php endif; ?>

                <div class="mt-5 text-end">
                    <a href="list.php" class="btn btn-light px-4 me-2 border">Annuler</a>
                    <input type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm" value="Mettre à jour">
                </div>

            </form>
        </div>
    </div>
</body>
</html>