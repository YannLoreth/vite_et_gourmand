<?php

/**
 * @var array $champs_formulaire   Champs des formulaires
 * @var array  $description_champ  Libellé, type, largeur...
 * @var bool   $lecture_seule      Bool de lecture seule pour désactiver les champs 
 */
?>

<form class="needs-validation" method="post" novalidate>

    <fieldset class="border rounded p-3 mt-4 mb-4">

        <legend class="fs-5">Vos coordonnées</legend>

        <div class="row g-3">

            <?php foreach ($champs_formulaire as $nom_champ => $description_champ) {
                if ($description_champ['groupe'] !== 'coordonnees' || $nom_champ === 'pays') {
                    continue;
                }
                require __DIR__ . '/../champs_formulaires.php';
            }
            ?>



            <?php foreach ($champs_formulaire as $nom_champ => $description_champ) {
                if ($description_champ['groupe'] !== 'identifiants' || $nom_champ === 'pass') {
                    continue;
                }
                $description_champ['verrouille'] = true;
                require __DIR__ . '/../champs_formulaires.php';
            }
            ?>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <?php if ($lecture_seule): ?>
                <a class="btn btn-primary" href="mon_espace.php?modifier=1">Modifier</a>
            <?php else: ?>
                <a class="btn btn-secondary" href="mon_espace.php">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            <?php endif; ?>
        </div>
    </fieldset>
</form>