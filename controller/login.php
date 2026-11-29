<?php
require_once "GestionUtilisateurs.php";
$gestion=new GestionUtilisateurs();
$login=$_POST['login'];
$mdp=$_POST['mdp'];
if($gestion->verifier($login,$mdp)!==null) {
    session_start();
    $_SESSION['nom']=$gestion->verifier($login,$mdp);
    $_SESSION['visites']=0;
    header('Location:../view/liste.php');
    exit;
}
header('Location:../view/login.php?error=1');
exit;

?>