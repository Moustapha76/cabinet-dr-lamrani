<?php
// Connexion à la base de données
include "connexion.php";

// Récupération des commandes
$req = $bdd->query('SELECT * FROM commandes');
$myCommandes = $req->fetchAll();

// Fonction pour les classes CSS de statut
function getStatusClass($statut) {
    switch (strtolower($statut)) {
        case 'en attente': return 'pending';
        case 'confirmée': return 'confirmed';
        case 'expédiée': return 'shipped';
        case 'livrée': return 'delivered';
        case 'annulée': return 'cancelled';
        default: return 'unknown';
    }
}
?>

<!-- HTML -->
<section class="orders">
    <?php include 'menu-commande.php'; ?>
    <table id="orders" class="display dark stripe" style="width:100%">
        <thead>
            <tr>
                <th class="membre">ID Commande</th>
                <th>Date</th>
                <th>Total</th>
                <th>Statut</th>
                <th class="actions">Facture</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($myCommandes)): ?>
                <tr class="no-orders">
                    <td colspan="5">Aucune commande trouvée.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($myCommandes as $commande): ?>
                    <?php $facture = htmlspecialchars(basename($commande['facture'])); ?>
                    <tr class="status-<?= getStatusClass($commande['statut']) ?>">
                        <td class="membre">CMD<?= $commande['id'] ?></td>
                        <td><?php echo date('j - m - Y', strtotime($commande['date_commande'])); ?></td>
                        <td><?= number_format($commande['total'], 2, ',', ' ') ?> Fcfa</td>
                        <td>
                            <span class="statut <?php if(htmlspecialchars($commande['statut']) == 1) echo 'read'; else echo 'wait'; ?>"><?php if(htmlspecialchars($commande['statut']) == 1) echo '<i class="fa-solid fa-square-check"></i> Livrée'; else echo '<i class="fa-solid fa-envelope"></i> En attente'?></span>
                        </td>
                        <td class="action">
                            <?php if ($facture): ?>
                                <span class="statut"><a href="./factures/<?= $facture ?>" target="_blank" title="Télécharger la facture"><i class="fa-solid fa-file-pdf"></i></a></span>
                                <span class="archive"><a href="deleteCommande.php?id=<?php echo $commande['id']; ?>" onclick="return(confirm('Voulez-vous supprimer cette commande ?'))" tile="Supprimer la commande"><i class="fa-solid fa-trash"></i></a></span>
                            <?php else: ?><span style="color: #aaa;">Pas de facture</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>
