<?php

// Vérification doublons mail
function compte_absent(PDO $pdo, string $email): bool
{
    $stmt_verif = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
    $stmt_verif->execute(['email' => $email]);
    $nb_comptes = $stmt_verif->fetchColumn();

    return $nb_comptes == 0;
}

// Création utilisateur 
function creer_utilisateur(PDO $pdo, array $donnees): bool
{
    $pass_hash = password_hash($donnees['pass'], PASSWORD_DEFAULT);

    $stmt_inscript = $pdo->prepare("INSERT INTO utilisateur (email, pass, prenom, nom, telephone, ville, pays, addresse_postale, code_postal, roles_id)
            VALUES (:email, :pass, :prenom, :nom, :telephone, :ville, :pays, :addresse_postale, :code_postal, 1)");
    return $stmt_inscript->execute([
        'email' => $donnees['email'],
        'pass' => $pass_hash,
        'prenom' => $donnees['prenom'],
        'nom' => $donnees['nom'],
        'telephone' => $donnees['telephone'],
        'ville' => $donnees['ville'],
        'pays' => $donnees['pays'],
        'addresse_postale' => $donnees['addresse_postale'],
        'code_postal' => $donnees['code_postal'],
    ]);
}

// Retrouver un utilisateur via son mail
function trouver_utilisateur(PDO $pdo, string $email): array|false
{
    $stmt_utilisateur_mail = $pdo->prepare("SELECT utilisateur_id, prenom, pass, roles_id FROM utilisateur WHERE email = :email");
    $stmt_utilisateur_mail->execute(['email' => $email]);
    return $stmt_utilisateur_mail->fetch(PDO::FETCH_ASSOC);
}

// Retrouver un utilisateur via son ID
function trouver_utilisateur_par_id(PDO $pdo, int $utilisateur_id): array|false
{
    $stmt_utilisateur_id = $pdo->prepare("SELECT utilisateur_id, prenom, nom, email, telephone, addresse_postale, code_postal, ville FROM utilisateur WHERE utilisateur_id = :utilisateur_id");
    $stmt_utilisateur_id->execute(['utilisateur_id' => $utilisateur_id]);
    return $stmt_utilisateur_id->fetch(PDO::FETCH_ASSOC);
}

//Enregistrer jeton de réinitialisation MDP
function enregistrer_jeton(PDO $pdo, int $utilisateur_id, string $jeton): bool
{
    $stmt_reinit = $pdo->prepare("UPDATE utilisateur SET jeton_reinit = :jeton, jeton_expiration = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE utilisateur_id = :utilisateur_id");
    return $stmt_reinit->execute([
        'jeton' => $jeton,
        'utilisateur_id' => $utilisateur_id
    ]);
}

// Trouver le jeton de réinit d'un utilisateur 
function trouver_par_jeton(PDO $pdo, string $jeton): array|false
{
    $stmt_jeton = $pdo->prepare("SELECT utilisateur_id FROM utilisateur WHERE jeton_reinit = :jeton AND jeton_expiration > NOW()");
    $stmt_jeton->execute(['jeton' => $jeton]);
    return $stmt_jeton->fetch(PDO::FETCH_ASSOC);
}

// Enregistrer Mot de passe après réinit
function changer_mot_de_passe(PDO $pdo, int $utilisateur_id, string $pass): bool
{
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt_new_pass = $pdo->prepare("UPDATE utilisateur SET pass = :pass_hash, jeton_reinit = null, jeton_expiration = null WHERE utilisateur_id = :utilisateur_id");
    return $stmt_new_pass->execute([
        'utilisateur_id' => $utilisateur_id,
        'pass_hash' => $pass_hash
    ]);
}

// Modifier coordonées utilisateur 

function modifier_utilisateur(PDO $pdo, int $utilisateur_id, array $donnees): bool
{
    $stmt_modif_user = $pdo->prepare("UPDATE utilisateur SET nom = :nom, prenom = :prenom, addresse_postale = :addresse_postale, ville = :ville, code_postal = :code_postal, telephone = :telephone WHERE utilisateur_id = :utilisateur_id");
    return $stmt_modif_user->execute([
        'nom' => $donnees['nom'],
        'prenom' => $donnees['prenom'],
        'addresse_postale' => $donnees['addresse_postale'],
        'ville' => $donnees['ville'],
        'code_postal' => $donnees['code_postal'],
        'telephone' => $donnees['telephone'],
        'utilisateur_id' => $utilisateur_id,
    ]);
}
