<?php

/**
 * @var array $statuts  Différents statuts de commande
 */
?>


<?php if (empty($commandes_utilisateur)) : ?>
    <p>Vous n'avez passé aucune commande.</p>
<?php else : ?>
    <table class="table">
        <thead>
            <tr>
                <th>N° Commande</th>
                <th>Date de commande</th>
                <th>Date de prestation</th>
                <th>Menu choisi</th>
                <th>Statut</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($commandes_utilisateur as $commande) : ?>
                <tr>
                    <td><?= htmlspecialchars($commande['numero_commande']) ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_commande']))) ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_prestation']))) ?></td>
                    <td><?= htmlspecialchars($commande['titre']) ?></td>
                    <td><span class="badge-statut statut-<?= htmlspecialchars($commande['libelle']) ?>"><?= htmlspecialchars($statuts[$commande['libelle'] ]['texte']) ?></span></td>
                    <td><?= htmlspecialchars(number_format($commande['prix_menu'], 2, ',', ' ') . ' €') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>