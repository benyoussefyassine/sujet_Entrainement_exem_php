<?php

class GestionUtilisateurs{

    private $login,$mdp,$nom;
  
        private $pdo;
        public function __construct(){
        $obj=new config();
        $this->pdo=$obj->getConnexion();

    }
    public function verifier($login,$mdp){
       $req="SELECT nom from utilisateur where 
       login='{$login}' and mdp='{$mdp}'
       "; 
       $res=$this->pdo->query($req);
       $nom=$res->fetch(PDO::FETCH_NUM);
       if(!$nom){
        return Null;
       }
       return $nom;
    }
    

}

?>