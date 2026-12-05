<?php

/**
 * @var array $commande  Tableau des informations de commande
 */
?>

<button type="button" class="btn btn-ticket btn-ticket-modifier" data-bs-toggle="modal" data-bs-target="#detail-<?= htmlspecialchars($commande['numero_commande']) ?>">
    Non, revenir
</button>

<form method="post">
    <input type="hidden" name="action" value="annuler_commande">
    <input type="hidden" name="numero_commande" value="<?= htmlspecialchars($commande['numero_commande']) ?>">
    <button type="submit" class="btn btn-ticket btn-ticket-annuler">Oui, annuler</button>
</form>