<?php
session_start();
require_once __DIR__ . "/../src/validation.php";
require_once __DIR__ . "/../src/utilisateur.php";
require_once __DIR__ . "/../src/config/database.php";
$donnees = [];
$erreur = [];

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}
$informations_utilisateur = trouver_utilisateur_par_id($pdo, $_SESSION['utilisateur_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach (['nom', 'prenom', 'telephone', 'addresse_postale', 'code_postal', 'ville'] as $champ) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }

    // Contrôle des champs vides (même principe que inscription.php)
    foreach ($donnees as $champ => $valeur_champ) {
        if ($valeur_champ === '') {
            $erreur[$champ] = 'Ce champ est obligatoire.';
        }
    }

    // Contrôle du format du téléphone et du code postal (fonctions de validation.php)
    $erreur_telephone = verifier_telephone($donnees['telephone']);
    if ($donnees['telephone'] !== '' && $erreur_telephone !== null) {
        $erreur['telephone'] = $erreur_telephone;
    }

    $erreur_code_postal = verifier_code_postal($donnees['code_postal']);
    if ($donnees['code_postal'] !== '' && $erreur_code_postal !== null) {
        $erreur['code_postal'] = $erreur_code_postal;
    }

    // On n'enregistre que s'il n'y a aucune erreur
    if (empty($erreur)) {
        modifier_utilisateur($pdo, $_SESSION['utilisateur_id'], $donnees);

        $_SESSION['prenom'] = $donnees['prenom'];

        header('Location: mon_espace.php');
        exit;
    }
}
$titre_page = "Mon Espace";
require_once __DIR__ . '/../src/partials/header.php';

$lecture_seule = !isset($_GET['modifier']);

// Infos de la base, remplacées par la saisie de l'utilisateur s'il y a eu une erreur
$donnees = array_merge($informations_utilisateur, $donnees);
$champs_formulaire = require __DIR__ . '/../src/config/champs.php';
?>

<section class="container mt-4 mb-auto">

    <h1>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?></h1>

    <form class="needs-validation" method="post" novalidate>

    <fieldset class="border rounded p-3 mt-4 mb-4">

        <legend class="fs-5">Vos coordonnées</legend>

        <div class="row g-3">

            <?php foreach ($champs_formulaire as $nom_champ => $description_champ) {
                if ($description_champ['groupe'] !== 'coordonnees' || $nom_champ === 'pays') {
                    continue;
                }
                require __DIR__ . '/../src/partials/champs_formulaires.php';
            }
            ?>



            <?php foreach ($champs_formulaire as $nom_champ => $description_champ) {
                if ($description_champ['groupe'] !== 'identifiants' || $nom_champ === 'pass') {
                    continue;
                }
                $description_champ['verrouille'] = true;
                require __DIR__ . '/../src/partials/champs_formulaires.php';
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

</section>

<?php require_once __DIR__ . '/../src/partials/footer.php'; ?>