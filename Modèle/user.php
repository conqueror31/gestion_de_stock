<?php
abstract class User{
private  $id;
private $nom ;       
private $prenom  ;     
private $password; 
private $email;
private $role        ;
private $createdAt  ;

//construct
public function __construct($id,$nom,$prenom,$password,$role,$createdAt,$email){
    $this->id=$id;
    $this->nom=$nom;
    $this->prenom=$prenom;
    $this->password=$password;
    $this->role=$role;
    $this->createdAt=$createdAt;
    $this->email=$email;
}
//getters
public function getId(){
    return $this->id;   
}
public function getNom(){
    return $this->nom;   
}
public function getPrenom(){
    return $this->prenom;   
}
public function getPassword(){
    return $this->password;   
}
public function getRole(){
    return $this->role;   
}
public function getCreatedAt(){
    return $this->createdAt;   
}
public function getEmail(){
    return $this->email;   
}
//setters
public function setId($id){
    $this->id=$id;   }
public function setNom($nom){
    $this->nom=$nom;   }
public function setPrenom($prenom){
    $this->prenom=$prenom;   }
public function setPassword($password){
    $this->password=$password;   }
public function setRole($role){
    $this->role=$role;   }
public function setCreatedAt($createdAt){
    $this->createdAt=$createdAt;   }
public function setEmail($email){
    $this->email=$email;   }
//to string
public function __toString(){
    return "id: ".$this->id." nom: ".$this->nom.
    " prenom: ".$this->prenom." password: ".$this->password.
    " role: ".$this->role." createdAt: ".$this->createdAt." email: ".$this->email;}

}
?>