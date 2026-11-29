<?php
ob_start();
session_start();


?>
<form action="" method="POST" class="mt-3">
    <div class="form-control mb-3">
        <label for="" class="label">titre</label>
        <input type="text" name="titre" class="input" value=<?= $film[0] ?>>
    </div>
    <div class="form-control mb-3">
        <label for="" class="label">Réalisateur</label>
        <input type="text" name="realisateur" class="input" value=<?= $film[1] ?> >
    </div>
    <div class="form-control">
        <label for="" class="label">genre</label>
        <select name="genre" id="" value=<?= $film[2] ?>>
            <option value="Drame">Drame</option>
            <option value="Comedie">Comedie</option>
            <option value="Action">Action</option>
        </select>
    </div>
    <div class="form-control mb-3">
        <label for="" class="label">duree</label>
        <input type="text" name="duree" class="input" value=<?= $film[3] ?>>
    </div>
    <div class="form-control mb-3">
        <label for="" class="label">note</label>
        <input type="text" name="note" class="input" value=<?= $film[4] ?>>
    </div>
    <input type="submit" class="btn" value="Enregistrer">
   
    
</form>


<?php
$titre="modifier le film n ";
$content=ob_get_clean();
include "layout.php" 

?>