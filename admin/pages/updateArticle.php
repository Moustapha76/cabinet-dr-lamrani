<?php
    include 'connexion.php';
    if(isset($_GET['id'])){
        $req = $bdd->prepare('SELECT * FROM articles WHERE ida = ?');
        $req->execute(array($_GET['id']));
        $articles = $req->fetchAll();
        $id = $articles[0]['ida'];
        $title = $articles[0]['titre'];
        $content = $articles[0]['contenu'];
        $categorieName = $articles[0]['sujet_id'];
        $img = $articles[0]['file'];
    }
    $cat = $bdd->query('SELECT * FROM sujet');
    $categories = $cat->fetchAll();
?>
<section id="service">
    <?php include 'menu-blog.php'; ?>
    <div class="addService bloc-contain">
        <form action="<?php if(isset($id)) echo 'saveArticle.php?id='.$id; else {echo "saveArticle.php";} ?>" method="POST" enctype="multipart/form-data">
            <div class="infos">
                <div class="input-group">
                    <div class="form-group">
                        <label for="titre">Titre</label>
                        <input type="text" id="titre" name="title" class="titre" value="<?php if(isset($title)) echo $title; else echo 'Titre'; ?>" />
                    </div>
                    <div class="form-group">
                        <label for="categorie">Sujet</label> 
                        <select name="sujet_id" id="categorie">
                            <?php foreach($categories as $categorie){ ?>
                            <option  name="sujet_id" value="<?= $categorie['id'] ?>"><?= $categorie['nom'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="premiumskinsandicons-fluent">Contenu</label>
                    <textarea name="content" id="premiumskinsandicons-fluent" cols="50" rows="10"><?php if(isset($content)) echo $content; else echo 'Site en cours d\'enrichissement...'; ?></textarea>
                </div>
                <div class="btn-group">
                    <?php
                    if(isset($id)){ ?>
                        <a class="btn btn-danger" href="deleteArticle.php?id=<?= $id ?>" onclick="return(confirm('Voulez-vous supprimer cet article ?'))">Supprimer <i class="fa-solid fa-trash"></i></a>
                    <?php }
                    ?>
                    <input type="submit" class="btn btn-primary" value="<?php if(isset($id)) echo "Sauvegarder"; else echo "Ajouter"; ?>"/>
                </div>
            </div>
            <div class="upload-box">
                <div class="upload-img">
                    <img id="preview" src="<?php if(isset($img)) echo $img; else echo "../../images/upload.png"; ?>" alt="image de l'article">
                </div>
                <label for="imgArticle" class="btn btn-primary"><?php if(isset($img)) echo "Modifier l'image"; else echo "Téléverser une image"; ?></label>
                <input type="file" id="imgArticle" name="imgArticle"/>
            </div>
        </form>
    </div>
</section>
<script>
var imgService = document.querySelector("#imgArticle");
var preview = document.querySelector("#preview");
imgService.addEventListener('change', function(e) {
    if (e.target.files.length > 0) {
        const url = URL.createObjectURL(e.target.files[0]);
        preview.src = url;
    }
})</script>