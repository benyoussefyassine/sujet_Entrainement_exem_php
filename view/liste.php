<?php
ob_start();

?>

<div class="container mt-3">
    <form action="" method="get" class="form-control">
        <label for="" >Titre content:  </label><input type="text" name="motcle" id="">
        <input type="submit" value="Rechercher" name="ok">
    </form>
    <p>Note moyenne des films affichés : <?=$note?>/10</p>
    <table class="table striped-table">
        <thead>
        <tr>
            <th>Titre</th>
            <th>Réalisateur</th>
            <th>Genre</th>
            <th>Durée</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
            <?php
            foreach ($films as  $film) {
                # code...
            ?>
            <tr>
                <td><?=$film[0]?></td>
                <td><?=$film[1]?></td>
                <td><?=$film[2]?></td>
                <td><?=$film[3]?></td>
                <td><?=$film[4]?></td>
                <td><a href="../controller/liste.php?id=<?=$film[0]?>">Modfier</a><a href="../controller/supprimer.php?id=<?=$film[0]?>">Supprimer</a></td>
            </tr>
            <?php
            }
            ?>
        </tbody>

    </table>
  
       



</div>












<?php
$titre="Catalogue des films";
$content=ob_get_clean();
include "layout.php"; 
?>