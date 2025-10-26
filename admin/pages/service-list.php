<?php

    include 'connexion.php';

    $req = $bdd->prepare('SELECT * FROM services');

    $req->execute();

    $services = $req->fetchAll();

?>

<section id="serviceList">

<?php include 'menu-service.php'; ?>

<table id="services" class="display dark stripe" style="width:100%">

  <thead>

      <tr>

          <th class="membre">Image</th>

          <th>Titre</th>

          <th>description</th>

          <th class="actions">Actions</th>

      </tr>

  </thead>

  <tbody>

    <?php foreach($services as $service){

      // $service['image'] = str_replace("../", "../../", $service['image']);

      ?>

      <tr>

        <td class="img membre">

          <a href="<?php if(isset($service['image'])) echo $service['image']; else echo "../../images/upload.png"; ?>" data-lightbox="example-set" data-title="<?=$service['nom']?>">

              <img src="<?php if(isset($service['image'])) echo $service['image']; else echo "../../images/upload.png"; ?>" alt="<?=$service['nom']?>"/>

          </a>

        </td>

        <td><?=$service['nom']?></td>

        <td><?= substr(strip_tags($service['description']), 0, 100) ?>...</td>

        <td class="action">

          <span class="statut"><a href="outil.php?p=addService&ids=<?=$service['id']?>" title="Modifier"><i class="fa-solid fa-pen-to-square"></i></a></span>

          <span class="option danger"><a href="deleteService.php?ids=<?=$service['id']?>" onclick="return(confirm('Voulez-vous supprimer ce service ?'))"><i class="fa-solid fa-trash"></i></a></span>

        </td>

      </tr>

    <?php } ?>

  </tbody>

</table>

</section>



