<?php
include "connexion.php";
try {
  $bdd->beginTransaction();
  if(isset($_GET['id']) && !empty($_GET['id'])){
    $id = strip_tags($_GET['id']);
 
    // Récupérer le chemin du fichier
    $req = $bdd->prepare('SELECT facture FROM commandes WHERE id = ?');
    $req->execute(array($key));
    $image = $req->fetch();

    if($image) {
        $filepath = str_replace("./", "../../", $image['facture']);

        // Vérifier si le fichier existe et le supprimer
        if(file_exists($filepath)) {
            unlink($filepath);
        }
    }
    
    // Supprimer la commande de la base de données
    $req = $bdd->prepare('DELETE FROM commandes WHERE id = ?');
    $req->execute(array($id));
    
    // Supprimer les détails de la commande
    $req = $bdd->prepare('DELETE FROM commande_details WHERE commande_id = ?');
    $req->execute(array($id)); 
  $bdd->commit();
  header("location:./outil.php?p=commande&action=delsuccess");

}
} catch (Exception $e) {
  $bdd->rollBack();
  header("location:./outil.php?p=produits&action=delerror");
}
exit();