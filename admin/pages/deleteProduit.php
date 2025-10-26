<?php
include "connexion.php";
// if(isset($_GET['ida']) && !empty($_GET['ida'])){
//   // Tip : PHP don't show sql error
//   // supprimer un produit
//   $ida = strip_tags($_GET['ida']);
//   $req = $bdd->prepare('DELETE FROM produits WHERE id = ?');
//   $req->execute(array($ida)); 
//   header("location:./outil.php?p=produits&opt=productList&page=1&action=delsuccess");
// }

try {
  $bdd->beginTransaction();
  if(isset($_GET['ida']) && !empty($_GET['ida'])){
    $id = strip_tags($_GET['ida']);
 
          // Récupérer le chemin du fichier
          $req = $bdd->prepare('SELECT image_url FROM produits WHERE id = ?');
          $req->execute(array($key));
          $image = $req->fetch();

          if($image) {
              $filepath = $image['image_url'];

              // Vérifier si le fichier existe et le supprimer
              if(file_exists($filepath)) {
                  unlink($filepath);
              }
          }
          $req = $bdd->prepare('DELETE FROM produits WHERE id = ?');
          $req->execute(array($id)); 
          // Supprimer le produit de la base de données
  $bdd->commit();
  header("location:./outil.php?p=produits&opt=productList&page=1&action=delsuccess");

}
} catch (Exception $e) {
  $bdd->rollBack();
  header("location:./outil.php?p=produits&action=delerror");
}
exit();