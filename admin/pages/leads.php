<?php
    include('connexion.php'); 
    $req = $bdd->prepare("SELECT * FROM leads ORDER BY 'jour' DESC");
    $req->execute();
    $myleads = $req->fetchAll();
?>
<section class="leads">
  <?php include 'menu-lead.php'; ?>
  <table id="leads" class="display dark stripe" style="width:100%">
  <!-- <a class="btn btn-danger btn-left" href="delete.php" onclick="return(confirm('Voulez-vous supprimer tous les leads ?'))"><i class="fa-solid fa-trash"></i>Supprimer tous les leads</a> -->
    <thead>
        <tr>
            <th class="membre">Nom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Sujet</th>
            <th>Date</th>
            <th class="actions">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($myleads as $lead){ if($lead['archive'] == 1){continue;} ?>
          <tr>
            <td class="membre"><?=$lead['nom']?></td>
            <td><?=$lead['tel']?></td>
            <td><?=$lead['email']?></td>
            <td><?=$lead['sujet']?></td>
            <td><?php echo $formattedDate = date('j - m - Y', strtotime($lead['jour'])); ?></td>
            <td class="action">
              <span class="statut <?php if($lead['vu'] == 1) echo 'read'; else echo 'wait'; ?>"><?php if($lead['vu'] == 1) echo '<i class="fa-solid fa-square-check"></i>'; else echo '<i class="fa-solid fa-envelope"></i>'?></span>
              <span class="statut"><a href="outil.php?p=displayLead&id=<?php echo $lead['id']; ?>" title="Voir le message"><i class="fa-solid fa-eye"></i></a></span>
              <span class="archive">
              <?php if($lead['archive'] == 1){
                  echo 'Lead supprimé';
                }else{ ?>
                  <a href="delete.php?id=<?php echo $lead['id']; ?>" onclick="return(confirm('Voulez-vous supprimer ce message ?'))"><i class="fa-solid fa-trash"></i></a>
                <?php } ?>
                </span>
            </td>
          </tr>
        <?php } ?>
    </tbody>
  </table>
</section>



