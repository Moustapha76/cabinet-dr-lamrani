<?php
include('connexion.php');
if(isset($_GET['option'])){
    $categorieName = $_POST['nom'];
    $query = $bdd->prepare('INSERT INTO sujet (nom) VALUES (?)');
    $query->execute(array($categorieName));
    header('location:./outil.php?p=actu&opt=sujet&action=success');
}
else{
    // Mise à jour d'un article
    $title = $_POST['title'];
    $content = $_POST['content'];
    $categorie = $_POST['sujet_id'];
    if(isset($_FILES['imgArticle']) AND $_FILES['imgArticle']['error'] == 0){
        if($_FILES['imgArticle']['size'] <= 10000000){
            $infosimgArticle = pathinfo($_FILES['imgArticle']['name']);
            $extension = $infosimgArticle['extension'];
            $filename = sha1($_FILES['imgArticle']['name']).'.'.$extension;
            $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp');
            $file_path = "../../images/actu/".$filename;
            if(in_array($extension, $extensions_autorisees)){
                move_uploaded_file($_FILES['imgArticle']['tmp_name'],$file_path);
            }else{ header("location:./outil.php?p=actu&opt=articleList&page=1&action=extension"); }
        }else{ header("location:./outil.php?p=actu&opt=articleList&page=1&action=taille"); }
    }
    else{header("location:./outil.php?p=actu&opt=articleList&page=1&action=erreur");}

    if(isset($_GET['id']) && !empty($_GET['id'])){
        $id = strip_tags($_GET['id']);
        // Récupérer le chemin du fichier
        // $req1 = $bdd->prepare('SELECT file FROM articles WHERE ida = ?');
        // $req1->execute(array($id));
        // $image = $req1->fetch();
        // if($image){
        //     // $filepath = $image['file'];
        //     // // Vérifier si le fichier existe et le supprimer
        //     // if(file_exists($filepath)) {
        //     //     unlink($filepath);
        //     // }
        // }
        $req = $bdd->prepare('UPDATE articles SET titre = ?, contenu = ?, sujet_id = ?, file = ? WHERE ida = ?');
        $req->execute(array($title,$content,$categorie,$file_path,$id));
        header("location:./outil.php?p=actu&opt=articleList&page=1&action=ras");
    }else{
        $req = $bdd->prepare('INSERT INTO articles (titre,contenu,sujet_id,file) VALUES(?,?,?,?)');
        $req->execute(array($title,$content,$categorie,$file_path));
        header('location:./outil.php?p=actu&opt=articleList&page=1&action=success');
    }

}



?>