<?php
class saleItem{
    private $id ;
    private $saleId ;
    private $productId ;
    private $quantite ;
    private $prixUnitaire ;
    //constructeur
     function __construct($id,$saleId,$productId,$quantite,$prixUnitaire){
          $this->id=$id;
          $this->saleId=$saleId;
          $this->productId=$productId;
          $this->quantite=$quantite;
          $this->prixUnitaire=$prixUnitaire;
     }
     //getters
     function getId(){
         return $this->id;
     }
     function getSaleId(){
         return $this->saleId;
     }   
     function getProductId(){
         return $this->productId;
     }
     function getQuantite(){
         return $this->quantite;
     }
     function getPrixUnitaire(){
         return $this->prixUnitaire;
     }
     //setters
     function setId($id){
         $this->id=$id;
     }
     function setSaleId($saleId){
         $this->saleId=$saleId;
     }
     function setProductId($productId){
         $this->productId=$productId;
     }
     function setQuantite($quantite){
         $this->quantite=$quantite;
     }
     function setPrixUnitaire($prixUnitaire){
         $this->prixUnitaire=$prixUnitaire;
     }
      //toString
      function toString(){
         return "id: ".$this->id." saleId: ".$this->saleId." productId: ".$this->productId." quantite: ".$this->quantite." prixUnitaire: ".$this->prixUnitaire;
      }
}
?>