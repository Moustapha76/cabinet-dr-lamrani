<?php
    include 'connexion.php';
    $req = $bdd->prepare('SELECT * FROM categories');
    $req->execute();
    $categories = $req->fetchAll();
?>
<section id="serviceList">
<?php include 'menu-categorie.php'; ?>
<table id="services" class="display dark stripe" style="width:100%">
  <thead>
      <tr>
          <th class="membre">Image</th>
          <th>Nom</th>
          <th>description</th>
          <th class="actions">Actions</th>
      </tr>
  </thead>
  <tbody>
    <?php foreach($categories as $category){
      // $category['image'] = str_replace("../", "../../", $category['image']);
      ?>
      <tr>
        <td class="img membre">
          <a href="<?php if(isset($category['image'])) echo $category['image']; else echo "../../images/upload.png"; ?>" data-lightbox="example-set" data-title="<?=$category['nom']?>">
              <img src="<?php if(isset($category['image'])) echo $category['image']; else echo "../../images/upload.png"; ?>" alt="<?=$category['nom']?>"/>
          </a>
        </td>
        <td><?=$category['nom']?></td>
        <td><?=$category['description']?></td>
        <td class="action">
          <span class="statut"><a href="outil.php?p=addCategory&idc=<?=$category['id']?>" title="Modifier"><i class="fa-solid fa-pen-to-square"></i></a></span>
          <span class="option danger"><a href="deleteCategorie.php?idc=<?=$category['id']?>" onclick="return(confirm('Voulez-vous supprimer cette catégorie ?'))"><i class="fa-solid fa-trash"></i></a></span>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>
</section>

