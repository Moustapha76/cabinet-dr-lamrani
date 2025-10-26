<section class="articleview">
<div class="list-actu">
<?php include 'menu-blog.php'; ?>
<?php
include "connexion.php";
$req = $bdd->query('SELECT * FROM articles INNER JOIN sujet ON articles.sujet_id = sujet.id ORDER BY pub DESC');
$articles = $req->fetchAll();
$numberOfArticles = sizeOf($articles);
$articlesPerPage = 10;
$pages = ceil($numberOfArticles / $articlesPerPage);
$p = $_GET['page'];

try {
    if(isset($_GET['opt'])){
  
    // liste des sujets
    if($_GET['opt'] == 'sujet'){
        $cat = $bdd->query('SELECT * FROM sujet');
        $categories = $cat->fetchAll();
    ?>
        <form action="saveArticle.php?option=saveCategory" method="post" class="formcat">
                <label for="cat">Ajouter un sujet</label>
                <div class="flex">
                <input type="text" id="cat" name="nom" placeholder="Veuillez saisir le nom du sujet">
                <input type="submit" value="Ajouter le sujet" class="btn btn-primary">
                </div>
        </form>
        <table id="categories" class="display dark stripe" style="width:100%">
            <thead>
                <th class="membre">Nom du sujet</th>
                <th class="actions">Action</th>
            </thead>
            <tbody>
                <?php foreach ($categories as $key => $categorie){ ?>
                <tr>
                    <td><?= $categorie['nom']?></td>
                    <td>
                        <span class="option danger" title="Supprimer le sujet"><a href="deleteArticle.php?idc=<?=$categorie['id']?>" onclick="return(confirm('Voulez-vous supprimer ce suujet ?'))"><i class="fa-solid fa-trash"></i></a></span>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php }

    // liste des articles
    if($_GET['opt'] == 'articleList'){ ?>
    <table id="articles" class="display dark stripe" style="width:100%">
        <thead>
            <th></th>
            <th class="membre">Titre</th>
            <th>Sujet</th>
            <th>Date de publication</th>
            <th class="actions">Action</th>
        </thead>
        <tbody>
            <?php 
            foreach($articles as $key => $article){ 
            //   if ($key >= (($p - 1) * 10) && $key < ($p * 10)) {
              $titre = $article['titre'];
              $img = $article['file'];
              $id = $article['ida'];
              $pub = $article['pub'];
              $categorie = $article['nom'];
            ?>
            <tr>
                <td class="img">
                <a href="<?php if(isset($img)) echo $img; else echo "../../images/upload.png"; ?>" data-lightbox="example-set" data-title="<?=$image['file_name']?>">
                    <img src="<?php if(isset($img)) echo $img; else echo "../../images/upload.png"; ?>" alt="image de l'article">
                </a>
                </td>
                <td><?=$titre?></td>
                <td><?= $categorie ?></td>
                <td><?=$pub?></td>
                <td class="action">
                    <span class="option" title="Voir l'article"><a href="outil.php?p=actu&id=<?=$id?>"><i class="fa-solid fa-eye"></i></a></span>
                    <span class="option" title="Modifier l'article"><a href="outil.php?p=updateArticle&id=<?=$id?>"><i class="fa-solid fa-pen-to-square"></i></a></span>
                    <span class="option danger" title="Supprimer l'article"><a href="deleteArticle.php?ida=<?=$id?>" onclick="return(confirm('Voulez-vous supprimer cet article ?'))"><i class="fa-solid fa-trash"></i></a></span>
                </td>
            </tr>
            <?php 
            // }
            }
            ?>
        </tbody>
    </table>


    <?php }

    // Affichage d'un article
    }elseif(isset($_GET['id'])){
        $id = $_GET['id'];
        $datas = $bdd->prepare('SELECT * FROM articles WHERE ida=?');
        $datas->execute(array($id));
        $dat = $datas->fetchAll();
?>
    <div class="articleview">
        <a href="outil.php?p=actu&opt=articleList&page=1" class="btn">Retour à la liste</a>
        <div class="article">
            <div class="img">
                <div class="sticky">
                <img src="<?=$dat[0]['file'] ?>" alt="<?= $dat[0]['titre'] ?>">
                </div>
            </div>
            <div class="describeArticle">
                <h2><?= $dat[0]['titre'] ?></h2>
                <?= $dat[0]['contenu'] ?>
                <small><b>Publié le : </b><?= date('j/m/Y', strtotime($dat[0]['pub']));?></small>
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