<?php
include "connexion.php";
if(isset($_GET['idc'])){
  // supprimer une catégorie
  $idc = strip_tags($_GET['idc']);
  $req = $bdd->prepare('DELETE FROM sujet WHERE id = ?');
  $req->execute(array($idc));
  header("location:./outil.php?p=actu&opt=sujet&action=delsuccess");

}
else{
  // supprimer un article
  $ida = strip_tags($_GET['ida']);
  // Récupérer le chemin du fichier
  $req1 = $bdd->prepare('SELECT file FROM articles WHERE ida = ?');
  $req1->execute(array($ida));
  $image = $req1->fetch();

  if($image) {
      $filepath = $image['file'];

      // Vérifier si le fichier existe et le supprimer
      if(file_exists($filepath)) {
          unlink($filepath);
      }
  }
  
  $req = $bdd->prepare('DELETE FROM articles WHERE ida = ?');
  $req->execute(array($ida)); 
  header("location:./outil.php?p=actu&opt=articleList&page=1&action=delsuccess");
}