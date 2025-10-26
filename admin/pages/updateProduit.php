<?php
    include 'connexion.php';

    if(isset($_GET['id'])){
        $req = $bdd->prepare('SELECT * FROM produits WHERE id = ?');
        $req->execute(array($_GET['id']));
        $articles = $req->fetchAll();

        $id          = $articles[0]['id'];
        $categorieId = $articles[0]['categorie_id'];
        $title       = $articles[0]['nom'];

        // 🔹 Listes de sélection
        $type_matiere_options = ["Pex", "Pression", "Galva", "JR"];
        $dimension_options    = ["32", "40", "50", "63", "90", "100", "110", "125"];
        $angle_options        = ["45°", "1/8", "90°", "1/4"];
        $filetage_options     = ["Male", "Femelle", "Egaux"];
        $taille_options       = ["1216", "1418", "1620", "2025", "2632", "1/2", "3/4", "1''", "1''1/2", "1''1/4", "2''", "2''1/2", "2''1/4", "3''"];

        // 🔹 Valeurs sélectionnées depuis la BDD (explosion par virgule)
        $type_matiere_selected = !empty($articles[0]['type_matiere']) ? explode(",", $articles[0]['type_matiere']) : [];
        $dimension_selected    = !empty($articles[0]['dimension']) ? explode(",", $articles[0]['dimension']) : [];
        $angle_selected        = !empty($articles[0]['angle']) ? explode(",", $articles[0]['angle']) : [];
        $filetage_selected     = !empty($articles[0]['filetage']) ? explode(",", $articles[0]['filetage']) : [];
        $taille_selected       = !empty($articles[0]['taille']) ? explode(",", $articles[0]['taille']) : [];

        $img = $articles[0]['image_url'];
        // if($img == './images/articles/default.jpg'){
        //     $img = str_replace("./", "../../", $img);
        // }
    }else{
        // 🔹 Listes de sélection
        $type_matiere_options = ["Pex", "Pression", "Galva", "JR"];
        $dimension_options    = ["32", "40", "50", "63", "90", "100", "110", "125"];
        $angle_options        = ["45°", "1/8", "90°", "1/4"];
        $filetage_options     = ["Male", "Femelle", "Egaux"];
        $taille_options       = ["1216", "1418", "1620", "2025", "2632", "1/2", "3/4", "1''", "1''1/2", "1''1/4", "2''", "2''1/2", "2''1/4", "3''"];
        // 🔹 Valeurs sélectionnées par défaut (aucune)
        $type_matiere_selected = [];
        $dimension_selected    = [];
        $angle_selected        = [];
        $filetage_selected     = [];
        $taille_selected       = [];
    }

    $cat = $bdd->query('SELECT * FROM categories');
    $categories = $cat->fetchAll();
?>
<section id="service">
    <?php include 'menu-produit.php'; ?>
    <?php if(isset($id)){ ?>
        <a class="btn btn-retour" href="?p=produits&opt=productList&categoryFilter=<?= htmlspecialchars($categorieId) ?>">Retour</a>
    <?php } ?>
    <div class="addService bloc-contain">
        <form action="<?php if(isset($id)) echo 'saveProduit.php?id='.$id; else {echo "saveProduit.php";} ?>" method="POST" enctype="multipart/form-data">
            <div class="infos">
                <div class="input-group">
                    <div class="form-group">
                        <label for="titre">Nom du produit</label>
                        <input type="text" id="titre" name="nom" class="titre" value="<?php if(isset($title)) echo $title; else echo ''; ?>"  required/>
                    </div>
                    <div class="form-group">
                        <label for="categorie">Catégorie</label> 
                        <select name="categorie" id="categorie">
                            <?php foreach($categories as $categorie){ ?>
                                <option value="<?= $categorie['id'] ?>" <?= ($categorie['id'] == $categorieId) ? "selected" : "" ?>>
                                    <?= $categorie['nom'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <!-- Type / Matière -->
                    <div class="form-group">
                        <span class="lab">Type / Matière :</span>
                        <div class="label-group">
                            <?php foreach($type_matiere_options as $option): ?>
                                <label>
                                    <input type="checkbox" name="type_matiere[]" value="<?= $option ?>" 
                                        <?= in_array($option, $type_matiere_selected) ? "checked" : "" ?>>
                                    <?= $option ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Dimension -->
                    <div class="form-group">
                        <span class="lab">Dimension :</span>
                        <div class="label-group">
                            <?php foreach($dimension_options as $option): ?>
                                <label>
                                    <input type="checkbox" name="dimension[]" value="<?= $option ?>" 
                                        <?= in_array($option, $dimension_selected) ? "checked" : "" ?>>
                                    <?= $option ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Angle -->
                    <div class="form-group">
                        <span class="lab">Angle :</span>
                        <div class="label-group">
                            <?php foreach($angle_options as $option): ?>
                                <label>
                                    <input type="checkbox" name="angle[]" value="<?= $option ?>" 
                                        <?= in_array($option, $angle_selected) ? "checked" : "" ?>>
                                    <?= $option ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Filetage -->
                    <div class="form-group">
                        <span class="lab">Filetage :</span>
                        <div class="label-group">
                            <?php foreach($filetage_options as $option): ?>
                                <label>
                                    <input type="checkbox" name="filetage[]" value="<?= $option ?>" 
                                        <?= in_array($option, $filetage_selected) ? "checked" : "" ?>>
                                    <?= $option ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Taille -->
                    <div class="form-group">
                        <span class="lab">Taille :</span>
                        <div class="label-group">
                            <?php foreach($taille_options as $option): ?>
                                <label>
                                    <input type="checkbox" name="taille[]" value="<?= $option ?>" 
                                        <?= in_array($option, $taille_selected) ? "checked" : "" ?>>
                                    <?= $option ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="btn-group">
                    <?php if(isset($id)){ ?>
                        <a class="btn btn-danger" href="deleteProduit.php?id=<?= $id ?>" onclick="return(confirm('Voulez-vous supprimer cet article ?'))">Supprimer <i class="fa-solid fa-trash"></i></a>
                    <?php } ?>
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
})
</script>
