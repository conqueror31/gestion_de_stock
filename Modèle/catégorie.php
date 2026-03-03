<?php
class catégorie{
   private  $id;
   private  $nom;
   private  $description;
   //constructeur
    function __construct($id,$nom,$description){
         $this->id=$id;
         $this->nom=$nom;
         $this->description=$description;
    }
    //getters
    function getId(){
        return $this->id;
    }
    function getNom(){
        return $this->nom;
    }   
    function getDescription(){
        return $this->description;
    }
    //setters
    function setId($id){
        $this->id=$id;
    }
    function setNom($nom){
        $this->nom=$nom;
    }
    function setDescription($description){
        $this->description=$description;
    }
    //toString
    function toString(){
        return "id: ".$this->id." nom: ".$this->nom." description: ".$this->description;
    }
}
?>