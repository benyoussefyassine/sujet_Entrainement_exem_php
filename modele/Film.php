<?php

class Film{
   private $titre,$realisateur,$genre,$duree,$note;
   public function __get($name)
   {
      return $this->$name;
   } 
   public function __set($name, $value)
   {
      $this->$name=$value;
   }
      
   

}

?>