<?php
require "user.php";
class Administrateur extends User{
    
private array $permissions;
//construct
public function __construct($id,$nom,$prenom,$password,$role,$createdAt,$email,array $permissions){
    parent::__construct($id,$nom,$prenom,$password,$role,$createdAt,$email);
    $this->permissions=$permissions;}
//getters
public function getPermissions(){
    return $this->permissions;   
}
//setters
public function setPermissions($permissions){
    $this->permissions=$permissions;   }
//to string
public function __toString(){
    return parent::__toString()." permissions: ".implode(",",$this->permissions);}

public function getAll(PDO $pdo):array{
     $sql = 'SELECT * FROM users ORDER by role;';
     $resultSet = $pdo->query($sql);
     $users = [];
     while($ligne = $resultSet->fetch(PDO::FETCH_ASSOC) ) {
         if($ligne['role']=="admin"){
            $users[] = new Administrateur(
                id: $ligne['id'],
                nom: $ligne['nom'],
                prenom: $ligne['prenom'],
                password: $ligne['passwordHash'],
                email: $ligne['email'],
                role: $ligne['role'],
                createdAt: $ligne['createdAt'],
                permissions: explode(",",$ligne['permissions'])
            );
        } if($ligne['role']=="seller"){
            $users[] = new Vendeur(
                id: $ligne['id'],
                nom: $ligne['nom'],
                prenom: $ligne['prenom'],
                password: $ligne['passwordHash'],
                email: $ligne['email'],
                role: $ligne['role'],
                createdAt: $ligne['createdAt'],
                caisse: $ligne['caisse']
            );
         }
          if($ligne['role']=="supplier"){
            $users[] = new Fournisseur(
                id: $ligne['id'],
                nom: $ligne['nom'],
                prenom: $ligne['prenom'],
                password: $ligne['passwordHash'],
                email: $ligne['email'],
                role: $ligne['role'],
                createdAt: $ligne['createdAt'],
                supplierId: $ligne['supplierId']
            );
         }
     }

  return $users;  
}

}

?>