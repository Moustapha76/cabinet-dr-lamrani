<section class="articleview">

<div class="list-actu">

<?php include 'menu-produit.php';

include "connexion.php";

if(isset($_GET['categoryFilter'])){

    $req = $bdd->prepare('SELECT produits.id AS produit_id, produits.nom AS produit_nom, categories.id AS categorie_id, categories.nom AS categorie_nom, produits.image_url AS produit_img, produits.promo AS promo_produit, produits.nouveaute AS produit_new FROM produits INNER JOIN categories ON produits.categorie_id = categories.id WHERE categories.id = ?');

    $req->execute(array($_GET['categoryFilter']));

}

else{

    $req = $bdd->query('SELECT produits.id AS produit_id, produits.nom AS produit_nom, categories.id AS categorie_id, categories.nom AS categorie_nom, produits.image_url AS produit_img, produits.promo AS promo_produit, produits.nouveaute AS produit_new FROM produits INNER JOIN categories ON produits.categorie_id = categories.id');

}

$produits = $req->fetchAll();

$req->closeCursor();

try {

    if(isset($_GET['opt'])){

    // liste des catégories

    if($_GET['opt'] == 'category'){

        $cat = $bdd->query('SELECT * FROM categories');

        $categories = $cat->fetchAll();

    ?>

    <form action="saveCategory.php" method="post" class="formcat">

        <label for="cat">Ajouter une catégorie</label>

        <div class="flex">

            <input type="text" id="cat" name="categorie" placeholder="Veuillez saisir le nom de la catégorie">

            <input type="submit" value="Ajouter la catégorie" class="btn btn-primary">

        </div>

    </form>

    <table id="categories" class="display dark stripe" style="width:100%">

        <thead>

            <th class="membre">Nom de la Catégorie</th>

            <th class="actions">Action</th>

        </thead>

        <tbody>

            <?php foreach ($categories as $key => $categorie){ ?>

            <tr>

                <td><?= $categorie['categorie']?></td>

                <td>

                    <span class="option" title="Voir tout les produits"><a href="outil.php?p=actu&idc=<?=$categorie['categorieID']?>"><i class="fa-solid fa-eye"></i></a></span>

                    <span class="option danger" title="Supprimer la catégorie"><a href="deleteProduit.php?idc=<?=$categorie['categorieID']?>" onclick="return(confirm('Voulez-vous supprimer cette catégorie ?'))"><i class="fa-solid fa-trash"></i></a></span>

                </td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

    <?php }



    // liste des produits

    if($_GET['opt'] == 'productList'){?>

    <table id="articles" class="display dark stripe" style="width:100%">

        <thead>

            <th></th>

            <th class="membre">Nom</th>
            <th>Catégorie</th>
            <th class="actions">Action</th>
        </thead>

        <tbody>

            <?php 

             function getFirstWords($text, $limit = 30) {

                $words = preg_split('/\s+/', strip_tags($text)); // coupe par espace et retire les balises HTML

                $firstWords = array_slice($words, 0, $limit);

                return implode(' ', $firstWords);

            }

            foreach($produits as $key => $produit){ 

            //   if ($key >= (($p - 1) * 10) && $key < ($p * 10)) {

            $titre = $produit['produit_nom'];

            $img = $produit['produit_img'];

            if($img == './images/articles/default.jpg'){

                $img = str_replace("./", "../../", $img);

            }

            $id = $produit['produit_id'];

            $categorie = $produit['categorie_nom'];

            $promo = $produit['promo_produit'];

            $new = $produit['produit_new'];

            ?>

            <tr>

                <td class="img">

                <a href="<?php if(isset($img)) echo $img; else echo "../../images/upload.png"; ?>" data-lightbox="example-set" data-title="<?=$image['file_name']?>">

                    <img src="<?php if(isset($img)) echo $img; else echo "../../images/upload.png"; ?>" alt="image du produit">

                </a>

                </td>

                <td><a href="outil.php?p=updateProduit&id=<?=$id?>"><?=$titre?></a></td>

                <td><?= $categorie ?></td>

                <td class="action">

                    <span class="option<?php if($promo){echo ' promo';} ?>" title="Promotion"><a href="saveProduit.php?s=promo&idp=<?=$id?>&statut=<?php if($promo){echo 'on';}else{echo 'off';} ?>"><i class="fa-solid fa-coins"></i></a></span>

                    <span class="option<?php if($new){echo ' new';} ?>" title="Nouveauté"><a href="saveProduit.php?s=new&idp=<?=$id?>&statut=<?php if($new){echo 'on';}else{echo 'off';} ?>"><i class="fa-solid fa-heart"></i></a></span>

                    <span class="option" title="Voir l'article"><a href="outil.php?p=produits&id=<?=$id?>"><i class="fa-solid fa-eye"></i></a></span>

                    <span class="option" title="Modifier l'article"><a href="outil.php?p=updateProduit&id=<?=$id?>"><i class="fa-solid fa-pen-to-square"></i></a></span>

                    <span class="option danger" title="Supprimer l'article"><a href="deleteProduit.php?ida=<?=$id?>" onclick="return(confirm('Voulez-vous supprimer cet article ?'))"><i class="fa-solid fa-trash"></i></a></span>

                </td>

            </tr>

            <?php 

            //}

            }

            ?>

        </tbody>

    </table>





    <?php }



    // Ajout d'un article

    if($_GET['opt'] == 'addProduit'){}



    // Affichage d'un article

    }elseif(isset($_GET['id'])){

        $id = $_GET['id'];

        $datas = $bdd->prepare('SELECT * FROM produits WHERE id=?');

        $datas->execute(array($id));

        $dat = $datas->fetchAll();

        $img = $dat[0]['image_url'];

        if($img == './images/articles/default.jpg'){

            $img = str_replace("./", "../../", $img);

        }       

        $titre = $dat[0]['nom'];

        ?>

    <div class="articleview">

        <div class="article">

            <div class="img">

                <div class="sticky">

                <img src="<?= $img?>" alt="<?= $titre ?>">

                </div>

            </div>

            <div class="describeArticle">

                <h2><?= $titre ?></h2>
                <hr>

                <div class="btn-group">

                    <a href="outil.php?p=produits&opt=productList&page=1" class="btn">Retour à la liste</a>

                    <a href="outil.php?p=produits&opt=updateProduit&id=<?=$id?>" class="btn">Modifier</a>

                </div>

            </div>

        </div>

    </div>

<?php

    } 

}

    catch (Error $e) {

    die("Attention! n'entrez pas n'importe quoi");

}?>

</section>