<?php
session_start () ;
if (! isset ( $_SESSION ["user"]) ) {
 header ("Location : login .php ") ;
 exit ;
 }
 else{
    if($_SESSION["user"]["role"]=="admin"){
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "../../Modèle/Database.php";
    require_once "../../Modèle/Administrateur.php";
    require_once "../../Modèle/Vendeur.php";
    require_once "../../Modèle/Fournisseur.php";
    require_once "../../Contrôleur/hash.php";
    $id=0;
    $database = new Database();
    $pdo = $database->getConnection();
$admin=new Administrateur(0,"","","","admin","","",[]);
if($_POST["role"]=="admin"){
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
} elseif($_POST["role"]=="seller"){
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
    );}

  if($admin->create($pdo,$_POST["role"],$User)){
    header("Location: list.php");
    exit();
  }
 
    }
    }else{
    header("Location: ../auth/warning.html");

    }
    
    
}
?>
<body>
    <form action="create.php" method="post">
        <label for="nom">Nom:</label>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="prenom">Prénom:</label>
        <input type="text" id="prenom" name="prenom" required><br><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <label for="password">Mot de passe:</label>
        <input type="password" id="password" name="password" required><br><br>
        
        <label for="role">Rôle:</label>
        <select id="role" name="role" required onchange="toggleFields()">
            <option value="">-- Sélectionnez un rôle --</option>
            <option value="admin">Admin</option>
            <option value="seller">Seller</option>
            <option value="supplier">Supplier</option>
        </select><br><br>
        
        <!-- Champ pour Admin (Permissions) -->
        <div id="adminFields" style="display: none;">
            <label for="permissions">Permissions:</label>
            <input type="text" id="permissions" name="permissions" placeholder="create_user, edit_product, view_sales"><br>
            <small>Entrez les permissions séparées par des virgules</small><br><br>
        </div>
        
        <!-- Champ pour Seller (Caisse) -->
        <div id="sellerFields" style="display: none;">
            <label for="caisse">Caisse:</label>
            <input type="text" id="caisse" name="caisse" placeholder="Nom de la caisse"><br><br>
        </div>
        
        <!-- Champ pour Supplier (Supplier ID) -->
        <div id="supplierFields" style="display: none;">
            <label for="supplierId">Supplier ID:</label>
            <input type="number" id="supplierId" name="supplierId" placeholder="ID du fournisseur"><br><br>
        </div>
        
        <input type="submit" value="Créer">
    </form>

    <script>
        function toggleFields() {
            // Récupérer la valeur sélectionnée
            var role = document.getElementById('role').value;
            
            // Cacher tous les champs spécifiques
            document.getElementById('adminFields').style.display = 'none';
            document.getElementById('sellerFields').style.display = 'none';
            document.getElementById('supplierFields').style.display = 'none';
            
            // Afficher le champ correspondant au rôle sélectionné
            if (role === 'admin') {
                document.getElementById('adminFields').style.display = 'block';
            } else if (role === 'seller') {
                document.getElementById('sellerFields').style.display = 'block';
            } else if (role === 'supplier') {
                document.getElementById('supplierFields').style.display = 'block';
            }
        }
        
        // Appeler la fonction au chargement de la page au cas où un rôle serait pré-sélectionné
        window.onload = function() {
            toggleFields();
        };
    </script>
</body>