<?php
class sale{
  private $id ;
  private $sellerId ;
  private $totalTTC ;
  private $dateVente ;
  private $status ;
  //constructeur
   function __construct($id,$sellerId,$totalTTC,$dateVente,$status){
        $this->id=$id;
        $this->sellerId=$sellerId;
        $this->totalTTC=$totalTTC;
        $this->dateVente=$dateVente;
        $this->status=$status;
   }
   //getters
   function getId(){
       return $this->id;
   }
   function getSellerId(){
       return $this->sellerId;
   }   
   function getTotalTTC(){
       return $this->totalTTC;
   }
   function getDateVente(){
       return $this->dateVente;
   }
   function getStatus(){
       return $this->status;
   }
   //setters
   function setId($id){
       $this->id=$id;
   }
   function setSellerId($sellerId){
       $this->sellerId=$sellerId;
   }
   function setTotalTTC($totalTTC){
       $this->totalTTC=$totalTTC;
   }
   function setDateVente($dateVente){
       $this->dateVente=$dateVente;
   }
   function setStatus($status){
       $this->status=$status;
   }
    //toString
    function toString(){
       return "id: ".$this->id." sellerId: ".$this->sellerId." totalTTC: ".$this->totalTTC." dateVente: ".$this->dateVente." status: ".$this->status;
    }
}
?>