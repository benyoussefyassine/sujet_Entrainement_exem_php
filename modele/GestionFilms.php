<?php
require_once 'config.php';
include 'Film.php';

class GestionFilms{
    private $pdo;
    public function __construct(){
        $obj=new config();
        $this->pdo=$obj->getConnexion();
    }
    public function listerFilms( $motCle ){
        $req="SELECT * from film where titre Like %$motCle order by titre";
        if(empty($motCle)){
            $req="SELECT * from film  order by titre";
        }
        
        $res=$this->pdo->query($req);
        $films=$res->fetchAll(PDO::FETCH_NUM);
        return $films;
    }
    public function obtenirFilm($id){
        $req="SELECT * from film where id=$id";
        $res=$this->pdo->query($req);
        $film=$res->fetch(PDO::FETCH_NUM);
        return $film;

    }
    public function modifierFilm(Film $film, $id){
        $req="UPDATE film SET
        titre='{$film->__get('titre')}'
        realisateur='{$film->__get('realisateur')}'
        genre='{$film->__get('genre')}'
        duree='{$film->__get('duree')}'
        note='{$film->__get('note')}'
        WHERE  id='{$id}'

        ";
        return $this->pdo->exec($req);

    }
    public function supprimerFilm($id){
        $req="DELETE from film where id=$id";
        return $this->pdo->exec($req);

    }
    public function noteMoyenne($motCle) {
        $req="SELECT AVG(note) from film
        where titre Like %$motCle
        ";
        $res=$this->pdo->query($req);
        $films=$res->fetchAll(PDO::FETCH_NUM);
        if(empty($films)){
            return 0;
        }
        return $films;

    }


}



?>