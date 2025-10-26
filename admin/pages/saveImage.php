
<?php

include "connexion.php";



if(isset($_POST['okgalery'])){

    if(isset($_FILES['images'])){

        foreach($_FILES['images']['name'] as $key => $name) {  

            if($_FILES['images']['size'][$key] <= 20000000){

                // Vérifier l'extension du fichier    

                $infosimg = pathinfo($name, PATHINFO_EXTENSION);

                $extension = strtolower($infosimg);

                $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp');



                if(in_array($extension, $extensions_autorisees)){

                    

                    $tmpname = $_FILES['images']['tmp_name'][$key];

                    $filename = uniqid().".".$extension; // Éviter les conflits de noms

                    $filepath = '../../images/galerie/'.$filename;

                    

                    if(move_uploaded_file($tmpname, $filepath)) {

                        // Insérer dans la base de données

                        $req = $bdd->prepare('INSERT INTO galerie (file_name, filepath, lastupdate) VALUES (?, ?, NOW())');

                        $req->execute(array($filename, $filepath));

                    } 

                } else {

                    header("location:./outil.php?p=galery&action=extension");

                    exit();

                }

            } else {

                header("location:./outil.php?p=galery&action=taille");

                exit();

            }

        }

        header("location:./outil.php?p=galery&action=ras");

        exit();

    } else {

        header("location:./outil.php?p=galery&action=erreur");

        exit();

    }

}

elseif(isset($_POST['okdelete'])) {

    try {

        $bdd->beginTransaction();

        foreach($_POST as $key => $value) {

            if($key != 'okdelete') {



                // Récupérer le chemin du fichier

                $req = $bdd->prepare('SELECT filepath FROM galerie WHERE id = ?');

                $req->execute(array($key));

                $image = $req->fetch();



                if($image) {

                    $filepath = $image['filepath'];



                    // Vérifier si le fichier existe et le supprimer

                    if(file_exists($filepath)) {

                        unlink($filepath);

                    }

                }

                $req = $bdd->prepare('DELETE FROM galerie WHERE id = ?');

                $req->execute(array($key));

            }

        }

        $bdd->commit();

        header("location:./outil.php?p=galery&action=delsuccess");

    } catch (Exception $e) {

        $bdd->rollBack();

        header("location:./outil.php?p=galery&action=delerror");

    }

    exit();

}

else{

    header("location:./outil.php?p=galery");

    exit();

}

