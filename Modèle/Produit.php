<?php
class Produit{
     private $id ;
     private $nom ;
     private $description ;
     private $prixAchat ;
     private $prixVente ;
     private $categoryId ;
     private $supplierId ;
     private $quantite ;
     private $seuilAlerte ;
     private $createdAt ;

//construct
public function __construct($id,$nom,$description,$prixAchat,$prixVente,$categoryId,$supplierId,$quantite,$seuilAlerte,$createdAt){
    $this->id=$id;
    $this->nom=$nom;
    $this->description=$description;
    $this->prixAchat=$prixAchat;
    $this->prixVente=$prixVente;
    $this->categoryId=$categoryId;
    $this->supplierId=$supplierId;
    $this->quantite=$quantite;
    $this->seuilAlerte=$seuilAlerte;
    $this->createdAt=$createdAt;}

//getters
public function getId(){
    return $this->id;   }
public function getNom(){
    return $this->nom;   }
public function getDescription(){
    return $this->description;   }
public function getPrixAchat(){
    return $this->prixAchat;   }
public function getPrixVente(){
    return $this->prixVente;   }
public function getCategoryId(){
    return $this->categoryId;   }
public function getSupplierId(){
    return $this->supplierId;   }
public function getQuantite(){
    return $this->quantite;   }
public function getSeuilAlerte(){
    return $this->seuilAlerte;   }
public function getCreatedAt(){
    return $this->createdAt;   }

//setters
public function setId($id){
    $this->id=$id;   }
public function setNom($nom){
    $this->nom=$nom;   }
public function setDescription($description){
    $this->description=$description;   }
public function setPrixAchat($prixAchat){
    $this->prixAchat=$prixAchat;   }
public function setPrixVente($prixVente){
    $this->prixVente=$prixVente;   }
public function setCategoryId($categoryId){
    $this->categoryId=$categoryId;   }
public function setSupplierId($supplierId){
    $this->supplierId=$supplierId;   }
public function setQuantite($quantite){
    $this->quantite=$quantite;   }
public function setSeuilAlerte($seuilAlerte){
    $this->seuilAlerte=$seuilAlerte;   }
public function setCreatedAt($createdAt){
    $this->createdAt=$createdAt;   }

//toString
public function __toString(){
    return "Produit{id:".$this->id.", nom:".$this->nom.",
     description:".$this->description.", 
     prixAchat:".$this->prixAchat.", 
     prixVente:".$this->prixVente.", categoryId:
     ".$this->categoryId.", supplierId:".$this->supplierId.",
     quantite:".$this->quantite.", seuilAlerte:".$this->seuilAlerte.",
     createdAt:".$this->createdAt."}";
}
}
?>
