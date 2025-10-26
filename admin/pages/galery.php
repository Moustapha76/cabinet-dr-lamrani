<?php
    include('connexion.php'); 
    $req = $bdd->prepare('SELECT * FROM galerie ORDER BY lastupdate DESC');
    $req->execute();
    $images = $req->fetchAll();
?>
<section id="galery">
    <div class="upload-container">
        <form action="./saveImage.php" method="post" enctype="multipart/form-data">
            <label for="images">Sélectionner des images :</label>
            <div class="form-group">
                <input type="file" name="images[]" id="images" multiple>
                <input type="submit" value="Valider" name="okgalery">
            </div>
        </form>
    </div>
    <div class="galerie-photos">
        <form action="./saveImage.php" method="post" enctype="multipart/form-data">
            <?php if(sizeof($images) != 0){ ?>
                <label for="all" id="select-all"><input type="checkbox" id="all" name="all"> Tout sélectionner</label>    
            <?php } ?>
            <div class="photos">    
            <?php 
            if(sizeof($images) == 0){
                echo "<p>Aucune image dans la galerie</p>";
            }else{
            foreach($images as $image){ ?>
                <div class="item-photo">
                    <input type="checkbox" name="<?= $image['id'] ?>" id="<?= $image['id'] ?>">
                    <label for="<?= $image['id'] ?>">
                        <img src="<?=$image['filepath']?>" alt="<?=$image['file_name']?>" title="<?=$image['file_name']?>">
                    </label>
                </div>
            <?php 
            }
            }
        ?>
            </div>
            <input type="submit" value="Supprimer" name="okdelete">
        </form>
    </div>
</section>

<script>
    document.getElementById("all")?.addEventListener("change", function() {
        let checkboxes = document.querySelectorAll(".item-photo input[type='checkbox']");
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
    });
</script>
