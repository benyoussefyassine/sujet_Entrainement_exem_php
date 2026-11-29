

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
$film=$gestion_film->obtenirFilm($id);
$res=$gestion_film->supprimerFilm($id);
if ($res) {
    # code...
    $_SESSION['message']="le film << $film[1] >> a été supprimé ";
    header("Location:../view/liste.php");
    exit;

}



?>

?>