<?php
class cart{
    private array $items;
    private int $sellerId;
    private DateTime $createdAt;
    //constructeur
    function __construct($sellerId){    
        $this->items = array();
        $this->sellerId = $sellerId;
        $this->createdAt = new DateTime();
    }
    //getters
    function getItems(){
        return $this->items;
    }
    function getSellerId(){
        return $this->sellerId;
    }
    function getCreatedAt(){
        return $this->createdAt;
    }
    //setters
    function setItems($items){
        $this->items = $items;
    }
    function setSellerId($sellerId){
        $this->sellerId = $sellerId;
    }
    function setCreatedAt($createdAt){
        $this->createdAt = $createdAt;
    }
     //toString
     function toString(){
        return "items: ".json_encode($this->items)." sellerId: ".$this->sellerId." createdAt: ".$this->createdAt->format('Y-m-d H:i:s');
     }
     
}
?>