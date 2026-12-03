<?php

// Trouver les commandes d'un utilisateur
function trouver_commandes_utilisateur(PDO $pdo, int $utilisateur_id): array
{
    $stmt_cmd_utilisateur = $pdo->prepare(
        "SELECT c.numero_commande, c.date_commande, c.date_prestation, c.prix_menu, c.prix_livraison, c.statut_commande_id, m.titre, s.libelle
    FROM commande c 
    INNER JOIN menus m
    ON c.menu_id = m.menu_id
    INNER JOIN statut_commande s
    ON c.statut_commande_id = s.statut_commande_id
    WHERE c.utilisateur_id = :utilisateur_id order by c.date_commande DESC"
    );
    $stmt_cmd_utilisateur->execute(['utilisateur_id' => $utilisateur_id]);
    return $stmt_cmd_utilisateur->fetchAll(PDO::FETCH_ASSOC);
}

// Annuler commande 

function annuler_commande(PDO $pdo, int $utilisateur_id, int $numero_commande): bool
{
    $stmt_annuler = $pdo->prepare(
        "UPDATE commande 
        SET statut_commande_id = (SELECT statut_commande_id FROM statut_commande WHERE libelle = 'annulee')
        WHERE numero_commande = :numero_commande
        AND utilisateur_id= :utilisateur_id
        AND statut_commande_id = (SELECT statut_commande_id FROM statut_commande WHERE libelle = 'en_attente')"
    );
    return $stmt_annuler->execute(['utilisateur_id' => $utilisateur_id, 'numero_commande' => $numero_commande]);
}
