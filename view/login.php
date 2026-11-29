<?php ob_start() ?>

<form action="../controller/login.php" method="post">
    <?php
        if(!isset($_GET['error'])){
            

    ?>
    <div class=".form-control.is-invalid">
        <p >identifinat invalid</p>
    </div>
    <?php } ?>
    <div class="form-control">
        <label for="" class="label">login</label><input type="text" class="input" name="login">
    </div>
    <div class="form-control">
        <label for="" class="label">mot de passe</label><input type="text" class="input" name="mdp">
    </div>
    <input type="submit" name="ok" value="envoyer" class="btn">
</form>


<?php
$titre="connexion";
$content=ob_get_clean();
include "layout.php";


?>

