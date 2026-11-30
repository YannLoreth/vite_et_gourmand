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

// Retrouver un utilisateur
function trouver_utilisateur(PDO $pdo, string $email): array|false
{
    $stmt_verif = $pdo->prepare("SELECT utilisateur_id, prenom, pass, roles_id FROM utilisateur WHERE email = :email");
    $stmt_verif->execute(['email' => $email]);
    return $stmt_verif->fetch(PDO::FETCH_ASSOC);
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