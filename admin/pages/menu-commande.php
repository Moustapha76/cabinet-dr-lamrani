<?php
function addZero($number){
    if($number < 10){
        return '0'.$number;
    }
    return $number;
}
    include('connexion.php'); 
    $req = $bdd->query("SELECT * FROM commandes ORDER BY 'date_commande' DESC");
    $all_commandes = $req->fetchAll();
    $commandes = addZero(count($all_commandes));
    
    $req = $bdd->query("SELECT * FROM commandes WHERE statut = 1");
    $all_commandes_lus = $req->fetchAll();
    $commandes_lus = addZero(count($all_commandes_lus));

    $req = $bdd->query("SELECT * FROM commandes WHERE archive = 1");
    $all_commandes_supprimes = $req->fetchAll();
    $commandes_supprimes = addZero(count($all_commandes_supprimes));

    $commandes_non_lus = addZero(count($all_commandes) - count($all_commandes_lus));

    $req->closeCursor();

?>

<div class="menu-top">
    <div class="card"><i class="fa-regular fa-envelope"></i><span><?php echo $commandes; ?></span>Commandes reçues</div>
    <div class="card"><i class="fa-regular fa-envelope-open"></i><span><?php echo $commandes_lus; ?></span>Commandes livrées</div>
    <div class="card"><i class="fa-solid fa-eye-slash"></i><span><?php echo $commandes_non_lus; ?></span>Commandes en attente</div>
    <div class="card"><i class="fa-solid fa-trash"></i><span><?php echo $commandes_supprimes; ?></span>Commandes supprimées</div>
</div>