<?php
/**
 * @var array $commande  La commande affichée (une ligne de trouver_commandes_utilisateur)
 * @var array $statuts   Différents statuts de commande
 */
?>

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