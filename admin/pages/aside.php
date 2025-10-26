<?php
require_once './modules.php';
if(isset($_GET['p']) && !empty($_GET['p'])){

    $p = $_GET['p'];

}

?>

<aside class="sidebar">

    <div id="leftside-navigation" class="nano">

      <a class="logo" href="?p=index" class="logo">Dashboard</a>
      <ul class="nano-content">
        <li><a class="<?php if($p=='profil'){echo 'active';} ?>" href="?p=profil"><i class="fa-solid fa-user"></i><span>Paramètres</span></a></li>
        <?php if($modules['Catalogue'] == 1): ?>
        <li><a class="<?php if($p=='commande'){echo 'active';} ?>" href="?p=commande"><i class="fa-solid fa-file-lines"></i><span>Commandes</span></a></li>
        <li><a class="<?php if($p=='clients'){echo 'active';} ?>" href="?p=clients"><i class="fa-solid fa-file-lines"></i><span>Clients</span></a></li>
        <li class="sub-menu">

          <a class="" href="javascript:void(0);"><i class="fa fa-cogs"></i><span>Catalogue</span><i class="arrow fa fa-angle-right pull-right"></i></a>

          <ul>          

            <li><a class="<?php if($p=='categorie-list'){echo 'active';} ?>" href="?p=categorie-list">Catégories</a></li>

            <li><a class="<?php if($p=='produits'){echo 'active';} ?>" href="?p=produits&opt=productList&page=1">Produits</a></li>

          </ul>

        </li>
        <?php endif; ?>
        <?php if($modules['Service'] == 1): ?>
        <li><a class="<?php if($p=='services'){echo 'active';} ?>" href="?p=services&opt=services&page=1"><i class="fa-solid fa-briefcase"></i><span>Services</span></a></li>
        <?php endif; ?>
        <?php if($modules['Galerie']) { ?>
        <li class="sub-menu"><a class="<?php if($p=='galery'){echo 'active';} ?>" href="?p=galery"><i class="fa-solid fa-camera"></i><span>Galerie</span></a></li>
        <?php } ?>
        <li class="sub-menu"><a class="<?php if($p=='leads'){echo 'active';} ?>" href="?p=leads"><i class="fa fa-envelope"></i><span>Leads</span></a></li>
        <?php if($modules['Actualité']) { ?>
        <li class="sub-menu"><a class="<?php if($p=='actu'){echo 'active';} ?>" href="?p=actu&opt=articleList&page=1"><i class="fa-solid fa-newspaper"></i><span>Actualités</span></a></li>
        <?php } ?>
        <li class="sub-menu"><a class="<?php if($p=='disconnect'){echo 'active';} ?>" href="?p=disconnect"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></a></li>
        <li class="sub-menu"><a href="../../index.php" target="__blank"><i class="fa-solid fa-eye"></i><span>Visiter le site</span></a></li>
      </ul>

    </div>

</aside>