<?php
class stock{
   private $id;
   private $productId;
   private $quantite;
   private $seuilAlerte;
   private $updatedAt;
   //constructeur
    function __construct($id,$productId,$quantite,$seuilAlerte,$updatedAt){
         $this->id=$id;
         $this->productId=$productId;
         $this->quantite=$quantite;
         $this->seuilAlerte=$seuilAlerte;
         $this->updatedAt=$updatedAt;
    }
    //getters
    function getId(){
        return $this->id;
    }
    function getProductId(){
        return $this->productId;
    }   
    function getQuantite(){
        return $this->quantite;
    }
    function getSeuilAlerte(){
        return $this->seuilAlerte;
    }
    function getUpdatedAt(){
        return $this->updatedAt;
    }
    //setters
    function setId($id){
        $this->id=$id;
    }
    function setProductId($productId){
        $this->productId=$productId;
    }
    function setQuantite($quantite){
        $this->quantite=$quantite;
    }
    function setSeuilAlerte($seuilAlerte){
        $this->seuilAlerte=$seuilAlerte;
    }
    function setUpdatedAt($updatedAt){
        $this->updatedAt=$updatedAt;
    }
     //toString
     function toString(){
        return "id: ".$this->id." productId: ".$this->productId." quantite: ".$this->quantite." seuilAlerte: ".$this->seuilAlerte." updatedAt: ".$this->updatedAt;
     }
}
?>