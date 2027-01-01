# Plan

Un test à la fois, de haut en bas. Cette liste appartient au développeur :
l'agent coche, mais n'ajoute rien en dehors de « Idées ».

## Itération 0 : le filet avant le code

- [x] Symfony et les outils sont installés
- [x] `composer check` passe : PHPUnit, PHPStan, Infection (`src/Domain/`, seuil 90 %)
- [x] Dépôt git initialisé, premier commit sur `main`
- [x] `tests/Acceptance/` est refusé en écriture à l'agent (essai réel)
- [x] La CI passe, `main` est protégée, l'agent ne fusionne pas sans demande
- [x] Un `float` ajouté à la main dans `src/Domain/` fait échouer `composer check`

## Itération 1 : calculer les soldes (PHP pur, sans page web)

Exemples, à écrire soi-même dans `tests/Acceptance/` :

- [x] Sans dépense, tous les soldes sont à 0
- [x] Alice paie 10,00 pour Alice et Bob : Alice +5,00, Bob -5,00
- [x] Alice paie 10,00 pour Bob seul : Alice +10,00, Bob -10,00
- [x] Alice paie 10,00 puis Bob paie 4,00, chaque fois pour les deux : Alice +3,00, Bob -3,00
- [x] Alice paie 10,00 pour Alice, Bob et Chloé : Alice +6,66, Bob -3,33, Chloé -3,33
      (règle : les centimes restants vont aux premiers participants de la liste)
- [x] Un montant nul ou négatif est refusé
- [x] Une dépense sans participant est refusée
- [x] Un participant cité deux fois dans une dépense est refusé
- [x] Alice paie 10,00 pour Bob, Chloé et Alice : Alice +6,67, Bob -3,34, Chloé -3,33
- [x] Une dépense qui cite une personne inconnue est refusée

Propriétés, vérifiées sur des centaines de dépenses aléatoires (graine affichée en cas d'échec) :

- [x] La somme des soldes vaut toujours 0
- [x] Les parts d'une dépense totalisent exactement son montant
- [x] Deux parts d'une même dépense diffèrent d'un centime au plus
- [x] L'ordre de saisie des dépenses ne change pas les soldes

## Itération 2 : une page Symfony

- [x] La page d'accueil affiche les soldes
- [x] Le formulaire ajoute une dépense, et les soldes changent
- [x] Un montant invalide affiche une erreur et n'enregistre rien
- [x] Un nom contenant du HTML est affiché échappé
- [x] Une dépense envoyée sans payeur affiche une erreur
- [x] Les dépenses sont conservées après rechargement (SQLite)

## Itération 3 : un peu de JS (Stimulus)

- [x] L'aperçu « x par personne » se met à jour pendant la saisie
- [x] Sans JavaScript, le formulaire fonctionne toujours
- [x] Un parcours complet passe dans un vrai navigateur

## Itération 4 : rembourser

- [ ] Proposer des virements qui ramènent tous les soldes à 0
- [ ] Propriété : après ces virements, chaque solde vaut 0
- [ ] Propriété : il y a au plus (nombre de personnes - 1) virements

## À la fin de chaque itération (15 minutes)

1. Introduire un bug à la main : un test doit échouer.
2. Lire le bilan de structure et trancher sur la conception.
3. Transformer chaque défaut trouvé à la main en test ou en règle.

À l'itération 1 seulement : lire tout le code, pour voir ce que le filet laisse passer.

## Idées (non validées)

