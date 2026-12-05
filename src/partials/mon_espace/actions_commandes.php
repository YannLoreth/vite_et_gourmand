<?php

/**
 * @var array $commande  La commande affichée (une ligne de trouver_commandes_utilisateur)
 * @var bool $commande_modifiable   Détermine si l'on peut modifier ou annuler la commande
 */
?>



<button type="button" class="btn btn-ticket btn-ticket-modifier" <?php if (!$commande_modifiable) : ?>disabled<?php endif; ?>>Modifier la commande</button>

<form method="post">
    <input type="hidden" name="action" value="annuler_commande">
    <input type="hidden" name="numero_commande" value="<?= htmlspecialchars($commande['numero_commande']) ?>">
    <button type="submit" class="btn btn-ticket btn-ticket-annuler" <?php if (!$commande_modifiable) : ?>disabled<?php endif; ?>>Annuler la commande</button>
</form>