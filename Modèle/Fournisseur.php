<?php
class Fournisseur extends User{
 private $supplierId ;

//construct
public function __construct($id,$nom,$prenom,$password,$role,$createdAt,$supplierId){
    parent::__construct($id,$nom,$prenom,$password,$role,$createdAt);
    $this->supplierId=$supplierId;} 
//getters
public function getSupplierId(){
    return $this->supplierId;   }   
//setters
public function setSupplierId($supplierId){
    $this->supplierId=$supplierId;   }
//to string
public function __toString(){
    return parent::__toString()." supplierId: ".$this->supplierId;}


}
?>
