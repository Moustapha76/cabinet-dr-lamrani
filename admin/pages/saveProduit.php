<?php

include 'connexion.php';

if(isset($_GET['idp'])){

    $idp = $_GET['idp'];

    $statut = $_GET['statut'];

    if($statut=='on'){$statut = 0;}else{$statut=1;}

    if($_GET['s'] == 'promo'){

        $prom = $bdd->prepare('UPDATE produits SET promo = ? WHERE id = ?');

        $prom->execute(array($statut,$idp));

    }

    if($_GET['s'] == 'new'){

        $new = $bdd->prepare('UPDATE produits SET nouveaute = ? WHERE id = ?');

        $new->execute(array($statut,$idp));

    }

    if(isset($_GET['page'])){

        $page = $_GET['page'];

        header("location:./outil.php?p=updateProduit&id=$idp");

    }else{

        header("location:./outil.php?p=updateProduit&id=$idp");

    }

}else{
// Mise à jour d'un produit

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';
$type_matiere = isset($_POST['type_matiere']) ? implode(",", $_POST['type_matiere']) : '';
$dimension = isset($_POST['dimension']) ? implode(",", $_POST['dimension']) : '';
$angle = isset($_POST['angle']) ? implode(",", $_POST['angle']) : '';
$filetage = isset($_POST['filetage']) ? implode(",", $_POST['filetage']) : '';
$taille = isset($_POST['taille']) ? implode(",", $_POST['taille']) : '';
if(isset($_FILES['imgArticle'])){

    if($_FILES['imgArticle']['error'] == 0){

        if($_FILES['imgArticle']['size'] <= 10000000){

            $infosimgArticle = pathinfo($_FILES['imgArticle']['name']);

            $extension = $infosimgArticle['extension'];

            $filename = sha1($_FILES['imgArticle']['name']).'.'.$extension;

            $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp');

            $file_path = "../../images/articles/".$filename;

            if(in_array($extension, $extensions_autorisees)){

                move_uploaded_file($_FILES['imgArticle']['tmp_name'],$file_path);

            }else{ header("location:./outil.php?p=updateProduit&id=$id&action=extension"); }

        }else{ header("location:./outil.php?p=updateProduit&id=$id&action=taille"); }

    }

    else{header("location:./outil.php?p=updateProduit&id=$id&action=erreur");}

}

if(isset($_GET['id']) && !empty($_GET['id'])){

    $id = strip_tags($_GET['id']);

    // Récupérer le chemin du fichier

    $req1 = $bdd->prepare('SELECT image_url FROM produits WHERE id = ?');

    $req1->execute(array($id));

    $image = $req1->fetch();



    if($image) {
        // $filepath = $image['image_url'];
        // Vérifier si le fichier existe et le supprimer
        // if(file_exists($filepath)) {
        //     unlink($filepath);
        // }
    }
    // Mise à jour du produit
    $req = $bdd->prepare('UPDATE produits 
            SET nom=?, categorie_id=?, image_url = ?, type_matiere=?, dimension=?, angle=?, filetage=?, taille=?
            WHERE id=?');
    $req->execute([$nom, $categorie, $file_path, $type_matiere, $dimension, $angle, $filetage, $taille, $id]);
    header("location:./outil.php?p=updateProduit&id=$id&action=ras");
}else{
    // Ajout d'un nouveau produit
    $req = $bdd->prepare('INSERT INTO produits (nom, categorie_id, image_url, type_matiere, dimension, angle, filetage, taille) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $req->execute([$nom, $categorie, $file_path, $type_matiere, $dimension, $angle, $filetage, $taille]);
    header('location:./outil.php?p=produits&opt=productList&page=1&action=success');
}


}