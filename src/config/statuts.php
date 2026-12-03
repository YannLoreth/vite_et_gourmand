<?php
// Textes affichés pour chaque statut de commande.
// La clé est le libellé enregistré dans la table statut_commande.
//   - texte           : ce qui s'affiche dans le badge
//   - explication     : ce que signifie le statut (détail de la commande, REC-44)
//   - prochaine_etape : ce qui se passera ensuite (affiché sur une ligne à part)
return [
  'en_attente' => [
    'texte' => 'En attente',
    'explication' => "Votre commande a bien été reçue. Elle doit encore être validée par notre équipe. Vous pouvez la modifier ou l'annuler jusqu'à ce qu'elle soit acceptée.",
    'prochaine_etape' => "Acceptée.",
  ],
  'accepte' => [
    'texte' => 'Acceptée',
    'explication' => "Notre équipe a validé votre commande. Elle ne peut plus être modifiée ni annulée.",
    'prochaine_etape' => "En préparation.",
  ],
  'en_preparation' => [
    'texte' => 'En préparation',
    'explication' => "Julie et José préparent votre menu en cuisine.",
    'prochaine_etape' => "En cours de livraison.",
  ],
  'en_cours_de_livraison' => [
    'texte' => 'En cours de livraison',
    'explication' => "Votre commande est en route vers l'adresse de livraison.",
    'prochaine_etape' => "Livrée.",
  ],
  'livre' => [
    'texte' => 'Livrée',
    'explication' => "Votre commande a été livrée.",
    'prochaine_etape' => "Retour du matériel s'il y a du matériel prêté, sinon Terminée.",
  ],
  'en_attente_du_retour_de_materiel' => [
    'texte' => 'Retour du matériel attendu',
    'explication' => "Merci de nous rapporter le matériel prêté.",
    'prochaine_etape' => "Terminée, une fois le matériel rendu.",
  ],
  'terminee' => [
    'texte' => 'Terminée',
    'explication' => "Votre commande est terminée. Merci pour votre confiance !",
    'prochaine_etape' => "Vous pouvez maintenant donner votre avis.",
  ],
  'annulee' => [
    'texte' => 'Annulée',
    'explication' => "Cette commande a été annulée.",
    'prochaine_etape' => "Aucune. Vous pouvez passer une nouvelle commande quand vous le souhaitez.",
  ],
];
