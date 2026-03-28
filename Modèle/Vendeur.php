<?php
require_once "user.php";           
class Vendeur extends User{
private $caisse ;
//construct
public function __construct($id,$nom,$prenom,$password,$role,$createdAt,$caisse,$email){
    parent::__construct($id,$nom,$prenom,$password,$role,$createdAt,$email);
    $this->caisse=$caisse;}
//getters
public function getCaisse(){
    return $this->caisse;   }
//setters
public function setCaisse($caisse){
    $this->caisse=$caisse;   }
//to string
public function __toString(){
    return parent::__toString()." caisse: ".$this->caisse;}
    
}
?>
