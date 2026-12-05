<?php

/**
 * @var array $commande  La commande affichée (une ligne de trouver_commandes_utilisateur)
 * @var bool $commande_modifiable   Détermine si l'on peut modifier ou annuler la commande
 */
?>



<button type="button" class="btn btn-ticket btn-ticket-modifier" <?php if (!$commande_modifiable) : ?>disabled<?php endif; ?>>Modifier la commande</button>


<button type="button" class="btn btn-ticket btn-ticket-annuler" data-bs-toggle="modal" data-bs-target="#annuler-<?= htmlspecialchars($commande['numero_commande']) ?>" <?php if (!$commande_modifiable) : ?>disabled<?php endif; ?>>Annuler la commande</button>