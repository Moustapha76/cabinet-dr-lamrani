<?php
include 'connexion.php';
$cat = $bdd->query('SELECT * FROM categories');
$categories = $cat->fetchAll();
?>
<div class="menu-top">
   <div class="dropdown">
        <button class="dropdown-toggle">Catégories</button>
        <ul class="dropdown-menu">
            <li>
                <a href="?p=produits&opt=productList" 
                class="<?= empty($_GET['categoryFilter']) ? 'active' : '' ?>">
                    Tout
                </a>
            </li>
            <?php foreach($categories as $categorie): ?>
                <li>
                    <a href="?p=produits&opt=productList&categoryFilter=<?= htmlspecialchars($categorie['id']) ?>"
                    class="<?= (isset($_GET['categoryFilter']) && $_GET['categoryFilter'] == $categorie['id']) ? 'active' : '' ?>">
                        <?= htmlspecialchars($categorie['nom']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="menu-list">
    <a class="btn btn-default <?php if(isset($_GET['opt']) && $_GET['opt']=='productList'){echo 'active';} ?>" href="outil.php?p=produits&opt=productList&page=1">Liste des produits</a>
    <a class="btn btn-default <?php if(isset($_GET['p']) && $_GET['p']=='offres'){echo 'active';} ?>" href="outil.php?p=offre">Offres</a>
    <a class="btn btn-default <?php if(isset($_GET['p']) && $_GET['p']=='nouveautes'){echo 'active';} ?>" href="outil.php?p=nouveautes">Nouveautés</a>
    <a class="btn btn-default <?php if(isset($_GET['p']) && $_GET['p']=='updateProduit'){echo 'active';} ?>" href="outil.php?p=updateProduit">Ajouter un produit</a>
    </div>
</div>