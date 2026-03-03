<?php
require "user.php";
class Administrateur extends User{
    
private array $permissions;
//construct
public function __construct($id,$nom,$prenom,$password,$role,$createdAt,array $permissions){
    parent::__construct($id,$nom,$prenom,$password,$role,$createdAt);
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

}
?>