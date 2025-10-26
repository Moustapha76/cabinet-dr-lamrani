<?php



if (isset($_GET['p'])) {



    $url = $_GET['p'];

    if($url == 'banner') {include("banner.php");}
    elseif ($url == 'addCategory') {include("addCategory.php");} 
    elseif ($url == 'categorie-list') {include("categorie-list.php");} 
    elseif ($url == 'addService') {include("addService.php");}
    elseif ($url == 'services') {include("service-list.php");}
    elseif ($url == 'displayLead') {include("displayLead.php");}
    elseif ($url == 'setting') {include("setting.php");}
    elseif ($url == 'accueil') {include("accueil.php");}
    elseif ($url == 'presentation'){include("accueil.php");}
    elseif ($url == 'actu'){include("blog.php");}
    elseif ($url == 'profil'){include("profil.php");}
    elseif ($url == 'produits'){include("produits.php");}
    elseif ($url == 'offre'){include("offres.php");}
    elseif ($url == 'nouveautes'){include("nouveautes.php");}
    elseif ($url == 'galery'){include("galery.php");}
    elseif ($url == 'updateArticle'){include("updateArticle.php");}
    elseif ($url == 'updateProduit'){include("updateProduit.php");}
    elseif ($url == 'commande'){include("commande.php");}
    elseif ($url == 'clients'){include("clients.php");}





    else{include("leads.php");} 



} else {header("location:outil.php");} 



// internal error in server due to escape after location



?>