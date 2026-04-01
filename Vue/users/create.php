<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /gestion_de_stock/Vue/auth/warning.html');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "../../Modèle/Database.php";
    require_once "../../Modèle/Administrateur.php";
    require_once "../../Modèle/Vendeur.php";
    require_once "../../Modèle/Fournisseur.php";
    require_once "../../Controleur/hash.php";
    $id = 0;
    $database = new Database();
    $pdo = $database->getConnection();
    $admin = new Administrateur(0, "", "", "", "admin", "", "", []);

    if ($_POST["role"] === "admin") {
        $User = new Administrateur(
            id: $id,
            nom: $_POST['nom'],
            prenom: $_POST['prenom'],
            password: hashPassword($_POST['password']),
            email: $_POST['email'],
            role: $_POST['role'],
            createdAt: date("Y-m-d H:i:s"),
            permissions: array_map('trim', explode(',', $_POST['permissions']))
        );
    } elseif ($_POST["role"] === "seller") {
        $User = new Vendeur(
            id: $id,
            nom: $_POST['nom'],
            prenom: $_POST['prenom'],
            password: hashPassword($_POST['password']),
            email: $_POST['email'],
            role: $_POST['role'],
            createdAt: date("Y-m-d H:i:s"),
            caisse: $_POST['caisse']
        );
    } else {
        $User = new Fournisseur(
            id: $id,
            nom: $_POST['nom'],
            prenom: $_POST['prenom'],
            password: hashPassword($_POST['password']),
            email: $_POST['email'],
            role: $_POST['role'],
            createdAt: date("Y-m-d H:i:s"),
            supplierId: $_POST['supplierId']
        );
    }

    if ($admin->create($pdo, $_POST["role"], $User)) {
        header("Location: list.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .sidebar{ width: 225px; height: 100%; background-color: #1e293b; position: fixed; top: 0; left: 0; padding-top: 20px; }
        .titre-sidebar{ color: white; text-align: center; font-size: large; font-weight: bold; margin-bottom: 20px; }
        .sidebar a{ color: #cbd5e1; display: block; padding: 15px 25px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active{ background-color: #334155; color: white; }
        .discobutt{ bottom: 5%; position: absolute; width: 100%; }
        .main-content { margin-left: 225px; padding: 40px; background-color: #f8fafc; min-height: 100vh; }
        /* Style spécifique au formulaire pour le rendre plus doux */
        .form-control:focus, .form-select:focus {
            border-color: #94a3b8;
            box-shadow: 0 0 0 0.25rem rgba(148, 163, 184, 0.25);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="titre-sidebar">Gestion Stock</div>
        <a href="/gestion_de_stock/Vue/dashboard/admin.php">Tableau de bord</a>
        <a href="list.php" class="active">Utilisateurs</a>
        <a href="#">Ventes</a>
        <a href="#">Fournisseurs</a><br><br>
        <a class="discobutt text-danger" href="/gestion_de_stock/Vue/auth/login.php">
            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
        </a>
    </div>

    <div class="main-content">
        <a href="list.php" class="text-decoration-none text-muted mb-4 d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour à la liste
        </a>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Nouvel Utilisateur</h2>
                <p class="text-muted">Remplissez les informations pour créer un compte.</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-4 shadow-sm border" style="max-width: 800px;">
            <form action="create.php" method="post">
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="nom" class="form-label fw-bold">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Alami" required>
                    </div>
                    <div class="col-md-6 mt-4 mt-md-0">
                        <label for="prenom" class="form-label fw-bold">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex: Youssef" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label fw-bold">Adresse Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="youssef@magasin.ma" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">Mot de passe provisoire</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>

                <hr class="my-5 text-muted">

                <div class="mb-4">
                    <label for="role" class="form-label fw-bold">Attribution du Rôle</label>
                    <select class="form-select form-select-lg" id="role" name="role" required onchange="toggleFields()">
                        <option value="" selected disabled>-- Sélectionnez un rôle pour débloquer les options --</option>
                        <option value="admin">Administrateur (Accès total)</option>
                        <option value="seller">Vendeur (Accès Caisse)</option>
                        <option value="supplier">Fournisseur (Accès externe)</option>
                    </select>
                </div>

                <div id="adminFields" class="bg-light p-4 rounded-3 mb-4 border" style="display: none;">
                    <label for="permissions" class="form-label fw-bold text-primary">Permissions Administrateur</label>
                    <input type="text" class="form-control" id="permissions" name="permissions" placeholder="Ex: create_user, edit_product">
                    <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Séparez chaque permission par une virgule.</div>
                </div>

                <div id="sellerFields" class="bg-light p-4 rounded-3 mb-4 border" style="display: none;">
                    <label for="caisse" class="form-label fw-bold text-success">Affectation Caisse</label>
                    <input type="text" class="form-control" id="caisse" name="caisse" placeholder="Ex: Caisse N°1">
                </div>

                <div id="supplierFields" class="bg-light p-4 rounded-3 mb-4 border" style="display: none;">
                    <label for="supplierId" class="form-label fw-bold text-warning">Liaison Fournisseur</label>
                    <input type="number" class="form-control" id="supplierId" name="supplierId" placeholder="ID de l'entreprise partenaire">
                </div>

                <div class="mt-5 text-end">
                    <a href="list.php" class="btn btn-light px-4 me-2 border">Annuler</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">Créer l'utilisateur</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleFields() {
            var role = document.getElementById('role').value;
            
            // Cacher tout avec une petite animation
            document.getElementById('adminFields').style.display = 'none';
            document.getElementById('sellerFields').style.display = 'none';
            document.getElementById('supplierFields').style.display = 'none';

            // Afficher le bon bloc
            if (role === 'admin') {
                document.getElementById('adminFields').style.display = 'block';
            } else if (role === 'seller') {
                document.getElementById('sellerFields').style.display = 'block';
            } else if (role === 'supplier') {
                document.getElementById('supplierFields').style.display = 'block';
            }
        }

        window.onload = function() { toggleFields(); };
    </script>
</body>
</html>