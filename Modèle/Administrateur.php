<?php
require_once "user.php";
require_once "Vendeur.php";
require_once "Fournisseur.php";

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
                permissions: isset($ligne['permissions']) && $ligne['permissions'] !== '' ? explode(",", $ligne['permissions']) : []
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


public function create(PDO $pdo,$role,$User):bool{
  if($role=="admin"){
    try{
    $sql = 'INSERT INTO users (nom, prenom, email, passwordHash, role, permissions) VALUES (:nom, :prenom, :email, :passwordHash, :role, :permissions)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $User->getNom(),
        ':prenom' => $User->getPrenom(),
        ':email' => $User->getEmail(),
        ':passwordHash' => $User->getPassword(),
        ':role' => $User->getRole(),
        ':permissions' => implode(",",$User->getPermissions())
    ]);
    } catch (PDOException $e) {
        // Gérer l'erreur, par exemple en affichant un message d'erreur
        echo "Erreur lors de la création de l'utilisateur : " . $e->getMessage();
        return false;
    }
  } elseif($role=="seller"){
    try{
    $sql = 'INSERT INTO users (nom, prenom, email, passwordHash, role, caisse) VALUES (:nom, :prenom, :email, :passwordHash, :role, :caisse)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $User->getNom(),
        ':prenom' => $User->getPrenom(),
        ':email' => $User->getEmail(),
        ':passwordHash' => $User->getPassword(),
        ':role' => $User->getRole(),
        ':caisse' => $User->getCaisse()
    ]);}
    catch (PDOException $e) {
        // Gérer l'erreur, par exemple en affichant un message d'erreur
        echo "Erreur lors de la création de l'utilisateur : " . $e->getMessage();
        return false;
    }
  } elseif($role=="supplier"){
    try{
    $sql = 'INSERT INTO users (nom, prenom, email, passwordHash, role, supplierId) VALUES (:nom, :prenom, :email, :passwordHash, :role, :supplierId)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $User->getNom(),
        ':prenom' => $User->getPrenom(),
        ':email' => $User->getEmail(),
        ':passwordHash' => $User->getPassword(),
        ':role' => $User->getRole(),
        ':supplierId' => $User->getSupplierId()
    ]);} catch (PDOException $e) {
        // Gérer l'erreur, par exemple en affichant un message d'erreur
        echo "Erreur lors de la création de l'utilisateur : " . $e->getMessage();
        return false;
    }
    }
    return true;
 
}




public function delete(PDO $pdo,$id):bool{
    $sql = 'DELETE FROM users WHERE id = :id';
    $stmt = $pdo->prepare($sql);
try {
    $stmt->execute([':id' => $id]);
} catch (PDOException $e) {
    // Gérer l'erreur, par exemple en affichant un message d'erreur
    echo "Erreur lors de la suppression de l'utilisateur : " . $e->getMessage();

}
return true;
}
public function update(PDO $pdo,$id,$role,$User):bool{ 
    if($role=="admin"){
        try{ 
        $sql = 'UPDATE users SET nom = :nom, prenom = :prenom, email = :email, passwordHash = :passwordHash, permissions = :permissions WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':nom' => $User->getNom(),
            ':prenom' => $User->getPrenom(),
            ':email' => $User->getEmail(),
            ':passwordHash' => $User->getPassword(),
            ':permissions' => implode(",",$User->getPermissions())
        ]);}
        catch (PDOException $e) {
            // Gérer l'erreur, par exemple en affichant un message d'erreur
            echo "Erreur lors de la mise à jour de l'utilisateur : " . $e->getMessage();
            return false;
        }
    
      } elseif($role=="seller"){
        try{
        $sql = 'UPDATE users SET nom = :nom, prenom = :prenom, email = :email, passwordHash = :passwordHash, caisse = :caisse WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':nom' => $User->getNom(),
            ':prenom' => $User->getPrenom(),
            ':email' => $User->getEmail(),
            ':passwordHash' => $User->getPassword(),
            ':caisse' => $User->getCaisse()
        ]);
    } catch (PDOException $e) {
        // Gérer l'erreur, par exemple en affichant un message d'erreur
        echo "Erreur lors de la mise à jour de l'utilisateur : " . $e->getMessage();  
        return false;
    }
    
      } elseif($role=="supplier"){
        try{
        $sql = 'UPDATE users SET nom = :nom, prenom = :prenom, email = :email, passwordHash = :passwordHash, supplierId = :supplierId WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':nom' => $User->getNom(),
            ':prenom' => $User->getPrenom(),
            ':email' => $User->getEmail(),
            ':passwordHash' => $User->getPassword(),
            ':supplierId' => $User->getSupplierId()
        ]);
    } catch (PDOException $e) {
        // Gérer l'erreur, par exemple en affichant un message d'erreur
        echo "Erreur lors de la mise à jour de l'utilisateur : " . $e->getMessage();   
        return false;
    }  
    }
    return true;
    }

 public function getById(PDO $pdo,$id):?User{
    $sql = 'SELECT * FROM users WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $ligne = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($ligne) {
        if($ligne['role']=="admin"){
            return new Administrateur(
                id: $ligne['id'],
                nom: $ligne['nom'],
                prenom: $ligne['prenom'],
                password: $ligne['passwordHash'],
                email: $ligne['email'],
                role: $ligne['role'],
                createdAt: $ligne['createdAt'],
                permissions: isset($ligne['permissions']) && !empty($ligne['permissions']) ? explode(",",$ligne['permissions']) : []
            );
        } if($ligne['role']=="seller"){
            return new Vendeur(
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
            return new Fournisseur(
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
    return null;
 }



}