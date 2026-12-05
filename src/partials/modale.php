<?php
/**
 * @var string $modale_id  ID de la modale 
 * @var string $modale_titre   Titre de la modale
 * @var string $modale_contenu   Contenu de la modale
 * @var string $modale_pied   Footer de la modale
 * @var string $modale_classe   Classe CSS de la modale
 */
?>



<div class="modal fade" id="<?= htmlspecialchars($modale_id) ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content <?= htmlspecialchars($modale_classe) ?>">
                        <div class="modal-header">
                            <h2 class="modal-title"><?= htmlspecialchars($modale_titre) ?></h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <?php require $modale_contenu; ?>
                        </div>
                        <div class="modal-footer">
                            <?php require $modale_pied; ?>
                        </div>
                    </div>
                </div>
            </div>