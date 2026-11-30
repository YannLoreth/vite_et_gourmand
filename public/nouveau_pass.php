<?php
session_start();
require_once __DIR__ . "/../src/validation.php";
require_once __DIR__ . "/../src/utilisateur.php";
require_once __DIR__ . "/../src/config/database.php";
$donnees = [];
$erreur = [];
$jeton = $_GET['jeton'] ?? '';
$fiche_utilisateur = trouver_par_jeton($pdo, $jeton);
$donnees['pass'] = $_POST['pass'] ?? '';
$champs_formulaire = require __DIR__ . '/../src/config/champs.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && $fiche_utilisateur) {

    foreach ($donnees as $champ => $valeur_champ) {
        if ($valeur_champ === '') {
            $erreur[$champ] = 'Ce champ est obligatoire.';
        }
    }
if (empty($erreur)) {
    $erreur_pass = verifier_mot_de_passe($donnees['pass']);

    if ($erreur_pass !== null) {
        $erreur['pass'] = $erreur_pass;
    } else {
        changer_mot_de_passe($pdo, $fiche_utilisateur['utilisateur_id'], $donnees['pass']);
        header('Location: connexion.php');
        exit;
    }
}
}

$titre_page = "Nouveau mot de passe";
require_once __DIR__ . '/../src/partials/header.php';
?>

<section class="container py-auto mb-auto mt-auto">
    <?php if ($fiche_utilisateur): ?>
        <form class="needs-validation" method="post" novalidate>

            <fieldset class="border rounded p-3 mt-4 mb-4">
                <legend class="fs-5">Votre nouveau mot de passe</legend>

                <div class="row g-3">

                    <?php foreach ($champs_formulaire as $nom_champ => $description_champ) {
                        if ($nom_champ !== ('pass')) {
                            continue;
                        }
                        require __DIR__ . '/../src/partials/champs_formulaires.php';
                    }
                    ?>

                </div>

            </fieldset>

            <div class="col-12 d-flex justify-content-end gap-2 mb-5">
                <button class="btn btn-primary" type="submit">Valider</button>
            </div>
        </form>

    <?php else : ?>
        <div class="alert alert-warning" role="alert">Ce lien est invalide ou expiré. Redemandez un nouveau lien sur la page <a href="pass_oublie.php">mot de passe oublié.</a> </div>

    <?php endif; ?>

    <p>Pour revenir à l'accueil <a href="index.php">il suffit de cliquer ici.</a></p>

</section>