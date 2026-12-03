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
            <div class="modal fade" id="detail-<?= htmlspecialchars($commande['numero_commande']) ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content ticket">
                        <div class="modal-header">
                            <h2 class="modal-title">Commande N°<?= htmlspecialchars($commande['numero_commande']) ?></h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="detail-menu"><?= htmlspecialchars($commande['titre']) ?></p>
                                <span class="badge-statut statut-<?= htmlspecialchars($commande['libelle']) ?>"><?= htmlspecialchars($statuts[$commande['libelle']]['texte']) ?></span>
                            </div>
                            <p class="detail-explication"><?= htmlspecialchars($statuts[$commande['libelle']]['explication']) ?></p>
                            <p class="detail-explication">Prochaine étape : <?= htmlspecialchars($statuts[$commande['libelle']]['prochaine_etape']) ?></p>
                            <div class="detail-dates">
                                <div class="detail-date">
                                    <span class="detail-date-libelle">Commandée le</span>
                                    <span class="detail-date-valeur"><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_commande']))) ?></span>
                                </div>
                                <div class="detail-date">
                                    <span class="detail-date-libelle">Prestation le</span>
                                    <span class="detail-date-valeur"><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_prestation']))) ?></span>
                                </div>
                            </div>
                            <div class="facturette">
                                <div class="facturette-ligne">
                                    <span>Menu</span>
                                    <span><?= htmlspecialchars(number_format($commande['prix_menu'], 2, ',', ' ') . ' €') ?></span>
                                </div>
                                <div class="facturette-ligne">
                                    <span>Livraison</span>
                                    <span><?= htmlspecialchars(number_format($commande['prix_livraison'], 2, ',', ' ') . ' €') ?></span>
                                </div>
                                <div class="facturette-ligne facturette-total">
                                    <span>Total</span>
                                    <span><?= htmlspecialchars(number_format($commande['prix_livraison'] + $commande['prix_menu'], 2, ',', ' ') . ' €') ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">

                            <button type="button" class="btn btn-ticket btn-ticket-modifier" <?php if (!$commande_modifiable) : ?>disabled<?php endif; ?>>Modifier la commande</button>

                            <form method="post">
                                <input type="hidden" name="action" value="annuler_commande">
                                <input type="hidden" name="numero_commande" value="<?= htmlspecialchars($commande['numero_commande']) ?>">
                                <button type="submit" class="btn btn-ticket btn-ticket-annuler" <?php if (!$commande_modifiable) : ?>disabled<?php endif; ?>>Annuler la commande</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>