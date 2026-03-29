<?php
if(isset($_GET["id"])){ 
session_start () ;
if (! isset ( $_SESSION ["user"]) ) {
 header ("Location : login.php ") ;
 exit ;
 }
 else{
    if($_SESSION["user"]["role"]=="admin"){
require "../../Modèle/Administrateur.php";
require "../../Modèle/Database.php";
$database = new Database();
$pdo = $database->getConnection();
$admin=new Administrateur(0,"","","","admin","","",[]);
    if($admin->delete($pdo,$_GET['id'])){
    header("Location: list.php");
}
     else{
    echo "Erreur lors de la suppression de l'utilisateur.";
}
    }
    else{
         header("Location: ../auth/warning.html");

    }
 }
}
else{
    header("Location: ../auth/warning.html");
}
?>