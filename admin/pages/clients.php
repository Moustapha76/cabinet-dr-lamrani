<?php
// Connexion à la base de données
include "connexion.php";

// Récupération des clients du clients
$req = $bdd->query('SELECT * FROM clients');
$clients = $req->fetchAll();

?>

<!-- HTML -->
<section class="clients">
    <?php // include 'menu-client.php'; ?>
    <table id="clients" class="display dark stripe" style="width:100%">
        <thead>
            <tr>
                <th class="membre">Raison sociale</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Adresse</th>
                <th>Date d'inscription</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clients)): ?>
                <tr class="no-clients">
                    <td colspan="5">Aucun client trouvé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($clients as $client): ?>
                    <?php $nom = htmlspecialchars(basename($client['nom'])); ?>
                    <tr>
                        <td class="membre"><?= $nom ?></td>
                        <td><?= $client['telephone'] ?></td>
                        <td><?= $client['email'] ?></td>
                        <td><?= $client['adresse'] ?></td>
                        <td><?php echo date('j - m - Y', strtotime($client['date_inscription'])); ?></td>
                        <td class="action">
                            <?php if ($nom): ?>
                                <span class="archive"><a href="deleteclient.php?id=<?php echo $client['id']; ?>" onclick="return(confirm('Voulez-vous supprimer cette client ?'))" tile="Supprimer le client"><i class="fa-solid fa-trash"></i></a></span>
                            <?php else: ?><span style="color: #aaa;">Pas de client</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>
