<?php
session_start();
require_once __DIR__ . "/../src/validation.php";
require_once __DIR__ . "/../src/utilisateur.php";
require_once __DIR__ . "/../src/config/database.php";
require_once __DIR__ . "/../src/commande.php";
$donnees = [];
$erreur = [];

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}
$informations_utilisateur = trouver_utilisateur_par_id($pdo, $_SESSION['utilisateur_id']);
$commandes_utilisateur = trouver_commandes_utilisateur($pdo, $_SESSION['utilisateur_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

if (($_POST['action'] ?? '') === 'annuler_commande') {
    annuler_commande($pdo, $_SESSION['utilisateur_id'], (int) $_POST['numero_commande']);
    header('Location: mon_espace.php');
    exit;
}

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
$statuts = require __DIR__ . '/../src/config/statuts.php';
?>

<section class="container mt-4 mb-auto">

    <h1>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?></h1>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#infos" type="button">Mes informations</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#commandes" type="button">Mes commandes</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="infos">
            <?php require_once __DIR__ . '/../src/partials/mon_espace/infos.php'; ?>
        </div>
        <div class="tab-pane fade" id="commandes">
            <?php require_once __DIR__ . '/../src/partials/mon_espace/commandes.php'; ?>
        </div>
    </div>

</section>

<?php require_once __DIR__ . '/../src/partials/footer.php'; ?>