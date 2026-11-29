<?php 
require_once "GestionFilms.php";
include "Film.php";
$gestion_film=new GestionFilms();
if(!isset($_SESSION['nom'])){
    header('Location:../view/login.php?error=1');
    exit;
}
$motcle=$_GET['motcle'] ?? "";
$films=$gestion_film->listerFilms($motcle);
$note=$gestion_film->noteMoyenne($motcle);
unset($_SESSION['message']);

include "../view/liste.php";

?>