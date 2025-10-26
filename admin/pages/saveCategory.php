<?php

include('connexion.php');

$id = strip_tags($_GET['idc']);

$nom = strip_tags($_POST['title']);

$description = $_POST['content'];

if(isset($_FILES['imgCategory']) AND $_FILES['imgCategory']['error'] == 0){

    if($_FILES['imgCategory']['size'] <= 2000000){

        $infosimgCategory = pathinfo($_FILES['imgCategory']['name']);

        $extension = $infosimgCategory['extension'];

        $filename = sha1($_FILES['imgCategory']['name']).'.'.$extension;

        $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp');

        $file_path = "../../images/categorie/".$filename;

        if(in_array($extension, $extensions_autorisees)){

            move_uploaded_file($_FILES['imgCategory']['tmp_name'],$file_path);

            

            if(isset($_GET['idc']) && !empty($_GET['idc'])){

                $req = $bdd->prepare('UPDATE categories SET nom = ?, description = ?, image = ? WHERE id = ?');

                $req->execute(array($nom,$description,$file_path,$id));

            }

            else{

                $req = $bdd->prepare('INSERT INTO categories (nom,description,image) VALUES(?,?,?)');

                $req->execute(array($nom,$description,$file_path));

            }

            

            header('location:./outil.php?p=categorie-list&action=success');

        }else{ header("Location:./outil.php?p=categorie-list&action=extension"); }

    }else{ header("Location:./outil.php?p=categorie-lists&action=taille"); }

   }

   elseif (isset($_GET['idc']) && !empty($_GET['idc'])) {

        $req = $bdd->prepare('UPDATE categories SET nom = ?, description = ? WHERE id = ?');

        $req->execute(array($nom,$description,$id));

        header("location:./outil.php?p=addCategory&idc=$id&action=ras");

    }

   else{header("Location: ./outil.php?p=addCategory&idc=$id&action=erreur");}

?>