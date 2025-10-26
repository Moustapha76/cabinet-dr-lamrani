<?php
    include 'connexion.php';
    $updateStatut = $bdd->prepare('UPDATE leads SET vu = 1 WHERE id = ?');
    $updateStatut->execute(array($_GET['id']));
    $req = $bdd->prepare("SELECT * FROM leads  WHERE id = ?");
    $req->execute(array($_GET['id']));
    $leads = $req->fetchAll();
    foreach($leads as $lead){
?>
    <div class="detail">
        <a href="outil.php?p=lead" onclick="history.back();" class="closer"><i class="fa-solid fa-xmark"></i></a>
        <p>Détails du message</p>   
        <div class="infos">
            <span><b>Nom : </b> <?=$lead['nom']?></span>
            <span><b>Téléphone : </b> <?=$lead['tel']?></span>
            <span><b>Email : </b> <?=$lead['email']?></span>
            <span><b>Sujet : </b> <?=$lead['sujet']?></span>
            <span><b>Message : </b> <?=$lead['msg']?></span>
            <span><b>Envoyé le : </b> <?= $lead['jour'] = date('j - m - Y', strtotime($lead['jour'])) ?></span>
        </div>
    </div>
<?php } ?>