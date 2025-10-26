<section class="articleview">

<div class="list-actu">

<?php include 'menu-produit.php';

include "connexion.php";

$req = $bdd->query('SELECT produits.id AS produit_id, produits.nom AS produit_nom, categories.id AS categorie_id, categories.nom AS categorie_nom, produits.image_url AS produit_img, produits.promo AS promo_produit, produits.nouveaute AS produit_new FROM produits INNER JOIN categories ON produits.categorie_id = categories.id WHERE produits.nouveaute = 1');

$produits = $req->fetchAll();

$req->closeCursor();



    // liste des nouveautes

    if($_GET['p'] == 'nouveautes'){?>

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

            // $img = str_replace("./", "../../", $img);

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

                <td><?=$titre?></td>

                <td><?= $categorie ?></td>

                <td class="action">

                    <span class="option<?php if($promo){echo ' promo';} ?>" title="Promotion"><a href="saveProduit.php?s=promo&idp=<?=$id?>&statut=<?php if($promo){echo 'on';}else{echo 'off';} ?>&page=nouveautes"><i class="fa-solid fa-coins"></i></a></span>

                    <span class="option<?php if($new){echo ' new';} ?>" title="Nouveauté"><a href="saveProduit.php?s=new&idp=<?=$id?>&statut=<?php if($new){echo 'on';}else{echo 'off';} ?>&page=nouveautes"><i class="fa-solid fa-heart"></i></a></span>

                    <span class="option" title="Voir l'article"><a href="outil.php?p=produits&id=<?=$id?>&page=nouveautes"><i class="fa-solid fa-eye"></i></a></span>

                    <span class="option" title="Modifier l'article"><a href="outil.php?p=updateProduit&id=<?=$id?>&page=nouveautes"><i class="fa-solid fa-pen-to-square"></i></a></span>

                    <span class="option danger" title="Supprimer l'article"><a href="deleteProduit.php?ida=<?=$id?>&page=nouveautes" onclick="return(confirm('Voulez-vous supprimer cet article ?'))"><i class="fa-solid fa-trash"></i></a></span>

                </td>

            </tr>

            <?php 

            //}

            }

            ?>

        </tbody>

    </table>



<?php

    } ?>

</section>