<?php

include('./connexion.php');
// $id = strip_tags($_GET['ids']);
$nom = strip_tags($_POST['title']);
$description = $_POST['content'];
if(isset($_FILES['imgService']) AND $_FILES['imgService']['error'] == 0){

    if($_FILES['imgService']['size'] <= 10000000){

        $infosimgService = pathinfo($_FILES['imgService']['name']);

        $extension = $infosimgService['extension'];

        $filename = sha1($_FILES['imgService']['name']).'.'.$extension;

        $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp');

        $file_path = "../../images/services/".$filename;

        if(in_array($extension, $extensions_autorisees)){

            move_uploaded_file($_FILES['imgService']['tmp_name'],$file_path);

            

            if(isset($_GET['ids']) && !empty($_GET['ids'])){

                $req = $bdd->prepare('UPDATE services SET nom = ?, description = ?, image = ? WHERE id = ?');

                $req->execute(array($nom,$description,$file_path,$id));

            }

            else{

                $req = $bdd->prepare('INSERT INTO services (nom,description,image) VALUES(?,?,?)');

                $req->execute(array($nom,$description,$file_path));

            }

            

            header('location:./outil.php?p=services&action=success');

        }else{ header("Location:./outil.php?p=services&action=extension"); }

    }else{ header("Location:./outil.php?p=services&action=taille"); }

   }
   elseif (isset($_GET['ids']) && !empty($_GET['ids'])) {

        $req = $bdd->prepare('UPDATE services SET nom = ?, description = ? WHERE id = ?');
        $req->execute(array($nom,$description,$id));
        header("location:./outil.php?p=addService&ids=$id&action=ras");

    }

   else{header("Location: ./outil.php?p=addService&ids=$id&action=erreur");}

?>