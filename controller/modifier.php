

<?php 
require_once "GestionFilms.php";
include "Film.php";
session_start();
$gestion_film=new GestionFilms();
$id=$_GET['id'];
if(!isset($_SESSION['nom'])){
    header('Location:../view/login.php?error=1');
    exit;
}
if (isset($_post['ok'])) {
    $titre=htmlspecialchars($_POST['titre']);
    $realisteur=htmlspecialchars($_POST['realisateur']);
    $genre=htmlspecialchars($_POST['genre']);
    $duree=htmlspecialchars($_POST['duree']);
    $note=htmlspecialchars($_POST['note']);
    if (!(empty($titre) && empty($realisteur) && empty($genre) && empty($duree) && empty($note) && !($note >=0 && $note<=10 ) )) {
        # code...
        $film= new Film($titre,$realisteur,$duree,$note);
        $res=$gestion_film->modifierFilm($film,$id);
        $_SESSION['message']="Film modifié avec succés";
        if ($res) {
            header('Location:../view/liste.php');
            exit;
        # code...
        }
    }
    else{
        header("Location:../view/modifier.php?error=1");
        exit;
    }
   
    
}

$film=$gestion_film->obtenirFilm($id);

include "../view/modifier.php";
header("Location:../view/liste.php");
exit;

?>

?>