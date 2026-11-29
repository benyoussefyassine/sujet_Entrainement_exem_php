<?php

class config{
    private $connexion;
    public function __construct()
    {
        $dsw="sql:host=localhost;dbname=e_bd;";
        $user="root";
        $pw="";
        try {
            $this->connexion=new PDO($dsw,$user,$pw);
        } catch (PDOException $e) {
            exit("Erreur de connexion :".$e->getMessage());
        }
        
    }
    public function getConnexion(){
        return $this->connexion;
    }


}

?>