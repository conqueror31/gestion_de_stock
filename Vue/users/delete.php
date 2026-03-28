<?php
require "../../Modèle/Administrateur.php";
require "../../Modèle/Database.php";
$database = new Database();
$pdo = $database->getConnection();
$admin=new Administrateur(0,"","","","admin","","",[]);
if($admin->delete($pdo,$_GET['id'])){
    header("Location: list.php");
}

?>