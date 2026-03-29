<?php
if(isset($_GET['id'])){
session_start () ;
if (! isset ( $_SESSION ["user"]) ) {
 header ("Location : login .php ") ;
 exit ;
 }
 else{
    if($_SESSION["user"]["role"]=="admin"){


require_once "../../Modèle/Database.php";
require_once "../../Modèle/Administrateur.php";
require_once "../../Modèle/Vendeur.php";
require_once "../../Modèle/Fournisseur.php";

$database = new Database();
$pdo = $database->getConnection();

if (!isset($_GET['id'])) {
    die("ID manquant");
}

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
        // If it's a comma-separated string, convert to array
        if (strpos($permissions, ',') !== false) {
            $permissions = array_map('trim', explode(",", $permissions));
        } else {
            // If it's a single value, make it an array
            $permissions = [$permissions];
        }
    }
    
    // Remove empty values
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
        echo "Erreur lors de la mise à jour.";
    }
}
 }
    else{
         header("Location: ../auth/warning.html");
 }
 }}
 else{
header("Location: ../auth/warning.html");
 }
 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur</title>
</head>
<body>

<h2>Modifier un utilisateur</h2>

<form action="edit.php?id=<?= $User->getId() ?>" method="post">

    <label>Nom:</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($User->getNom()) ?>" required><br><br>

    <label>Prénom:</label>
    <input type="text" name="prenom" value="<?= htmlspecialchars($User->getPrenom()) ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($User->getEmail()) ?>" required><br><br>

    <label>Mot de passe:</label>
    <input type="password" name="password"><br><br>
    <label>Rôle:</label>
    <input type="text" name="role" value="<?= htmlspecialchars($User->getRole()) ?>" readonly><br><br>


    <?php if($User->getRole() == "admin"): ?>
        <label>Permissions:</label>
        <input type="text" name="permissions" value="<?= htmlspecialchars(is_array($User->getPermissions()) ? implode(",", $User->getPermissions()) : $User->getPermissions()) ?>"><br><br>
        <small>Entrez les permissions séparées par des virgules (ex: create_user, edit_product, view_sales)</small><br><br>

    <?php elseif($User->getRole() == "seller"): ?>
        <label>Caisse:</label>
        <input type="text" name="caisse" value="<?= htmlspecialchars($User->getCaisse()) ?>"><br><br>

    <?php elseif($User->getRole() == "supplier"): ?>
        <label>Supplier ID:</label>
        <input type="number" name="supplierId" value="<?= htmlspecialchars($User->getSupplierId()) ?>"><br><br>
    <?php endif; ?>

    <input type="submit" value="Mettre à jour">

</form>

</body>
</html>