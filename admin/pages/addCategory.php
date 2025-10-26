<?php



    if(isset($_GET['idc'])){



        include 'connexion.php';



        $req = $bdd->prepare('SELECT * FROM categories WHERE id = ?');



        $req->execute(array($_GET['idc']));



        $categories = $req->fetchAll();



        $id = $categories[0]['id'];



        $title = $categories[0]['nom'];



        $content = $categories[0]['description'];



        $img = $categories[0]['image'];



        // echo $id.'<br/>'.$title.'<br/>'.$subtitle.'<br/>'.$content.'<br/>'.$img; 



    }



?>



<section id="service">



    <?php include 'menu-categorie.php'; ?>



    <div class="addService bloc-contain">



        <form action="<?php if(isset($id)) echo 'saveCategory.php?idc='.$id; else {echo "saveCategory.php";} ?>" method="POST"  enctype="multipart/form-data">



            <div class="infos">



               <div class="input-group full">



                   <div class="form-group">



                        <label for="titre">Nom de la catégorie</label>



                        <input type="text" id="titre" name="title" class="titre" value="<?php if(isset($title)) echo $title; else echo 'Nom de la catégorie'; ?>" />



                    </div>



               </div>



                <div class="form-group">



                    <label for="premiumskinsandicons-fluent">Description</label>



                    <textarea name="content" id="premiumskinsandicons-fluent" cols="50" rows="10"><?php if(isset($content)) echo $content; else echo 'Site en cours d\'enrichissement...'; ?></textarea>



                </div>



                <div class="btn-group">



                    <?php



                    if(isset($id)){ ?>



                        <a class="btn btn-danger" href="deleteCategorie.php?idc=<?= $id ?>" onclick="return(confirm('Voulez-vous supprimer cette catégorie ?'))">Supprimer <i class="fa-solid fa-trash"></i></a>



                    <?php }



                    ?>



                    <input type="submit" class="btn" value="<?php if(isset($id)) echo "Sauvegarder"; else echo "Ajouter"; ?>"/>



                </div>



            </div>



            <?php 



            if(isset($img)){



                // $img = str_replace("./", "../../", $categories[0]['image']);



                // $img = "../../images/categorie/plomberie.jpg";



            } else{



                $img = "../../images/upload.png";  



            }



            



            ?>



            <div class="upload-box">



                <a class="upload-img" href="<?php echo $img; ?>" data-lightbox="example-set" data-title="<?= $title ?>">



                    <img id="preview" src="<?php echo $img; ?>" alt="image de l'article">



                </a>



                <label for="imgService" class="btn btn-default"><?php if(isset($img)) echo "Modifier l'image"; else echo "Téléverser une image"; ?></label>



                <input type="file" id="imgService" name="imgCategory"/>



            </div>



        </form>



    </div>



</section>



<script>



var imgService = document.querySelector("#imgService");



var preview = document.querySelector("#preview");



var uploadimg = document.querySelector(".upload-img");



imgService.addEventListener('change', function(e) {



    if (e.target.files.length > 0) {



        const url = URL.createObjectURL(e.target.files[0]);



        preview.src = url;



        uploadimg.href = url;



    }



})</script>