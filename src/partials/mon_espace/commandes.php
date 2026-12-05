<?php

/**
 * @var array $statuts  Différents statuts de commande
 */
?>

<div class="border rounded p-3 mb-4 cadre-onglet">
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
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes_utilisateur as $commande) : ?>
                    <tr>
                        <td><?= htmlspecialchars($commande['numero_commande']) ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_commande']))) ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_prestation']))) ?></td>
                        <td><?= htmlspecialchars($commande['titre']) ?></td>
                        <td><span class="badge-statut statut-<?= htmlspecialchars($commande['libelle']) ?>"><?= htmlspecialchars($statuts[$commande['libelle']]['texte']) ?></span></td>
                        <td><?= htmlspecialchars(number_format($commande['prix_menu'], 2, ',', ' ') . ' €') ?></td>
                        <td><button type="button" class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#detail-<?= htmlspecialchars($commande['numero_commande']) ?>" aria-label="Voir le détail de la commande" title="Voir le détail"><i class="bi bi-eye-fill"></i></button></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php foreach ($commandes_utilisateur as $commande) : ?>
            <?php $commande_modifiable = $commande['libelle'] === 'en_attente'; ?>
            <?php $historique = trouver_historique_commande($pdo, $commande['numero_commande']); ?>
            <?php
            $modale_id      = 'detail-' . $commande['numero_commande'];
            $modale_titre   = 'Commande N°' . $commande['numero_commande'];
            $modale_classe  = 'ticket';
            $modale_contenu = __DIR__ . '/detail_commande.php';
            $modale_pied    = __DIR__ . '/actions_commandes.php';
            require __DIR__ . '/../modale.php';
            ?>
            <?php
            $modale_id      = 'annuler-' . $commande['numero_commande'];
            $modale_titre   = 'Annuler la commande';
            $modale_classe  = 'ticket';
            $modale_contenu = __DIR__ . '/annulation_message.php';
            $modale_pied    = __DIR__ . '/annulation_actions.php';
            require __DIR__ . '/../modale.php';
            ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>