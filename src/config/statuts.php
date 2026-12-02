<?php
// Textes affichés pour chaque statut de commande.
// La clé est le libellé enregistré dans la table statut_commande.
//   - texte       : ce qui s'affiche dans le badge
//   - explication : ce que signifie le statut et la suite (détail de la commande, REC-44)
return [
  'en_attente' => [
    'texte' => 'En attente',
    'explication' => "Votre commande a bien été reçue. Elle doit encore être validée par notre équipe. Vous pouvez la modifier ou l'annuler jusqu'à ce qu'elle soit acceptée. Prochaine étape : Acceptée.",
  ],
  'accepte' => [
    'texte' => 'Acceptée',
    'explication' => "Notre équipe a validé votre commande. Elle ne peut plus être modifiée ni annulée. Prochaine étape : En préparation.",
  ],
  'en_preparation' => [
    'texte' => 'En préparation',
    'explication' => "Julie et José préparent votre menu en cuisine. Prochaine étape : En cours de livraison.",
  ],
  'en_cours_de_livraison' => [
    'texte' => 'En cours de livraison',
    'explication' => "Votre commande est en route vers l'adresse de livraison. Prochaine étape : Livrée.",
  ],
  'livre' => [
    'texte' => 'Livrée',
    'explication' => "Votre commande a été livrée. S'il y a du matériel prêté, la prochaine étape est le retour du matériel. Sinon, la commande passe à Terminée.",
  ],
  'en_attente_du_retour_de_materiel' => [
    'texte' => 'Retour du matériel attendu',
    'explication' => "Merci de nous rapporter le matériel prêté. Une fois le matériel rendu, la commande passe à Terminée.",
  ],
  'terminee' => [
    'texte' => 'Terminée',
    'explication' => "Votre commande est terminée. Merci pour votre confiance ! Vous pouvez maintenant donner votre avis.",
  ],
];
