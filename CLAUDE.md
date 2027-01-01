# Partage de dépenses : règles de travail

Projet d'apprentissage, PHP / Symfony + JS. Le développeur pilote par les tests
et ne relit pas tout le code. Le filet de tests doit donc mériter sa confiance.

## Boucle de travail

Quand je dis « go » :

1. Prends le premier test non coché de `plan.md`, et lui seul.
2. ROUGE : écris ce test, lance-le, montre-moi le message d'échec.
   S'il passe tout de suite, arrête-toi et dis-le-moi.
3. VERT : écris le minimum de code pour le faire passer, puis lance `composer check`.
4. Coche le test dans `plan.md` et committe (`feat:` ou `fix:`).
5. REFACTOR : si un nettoyage est utile, fais-le tests au vert, dans un commit
   séparé (`refactor:`). Un refactor ne modifie aucune assertion.
6. Arrête-toi et résume en 3 lignes maximum : comportement ajouté, décision de
   conception prise, doute éventuel.

## Conception : je décide, tu proposes

- Avant tout nouveau concept (classe, service, table, dépendance entre modules),
  propose 2 ou 3 options en 10 lignes maximum, avec leurs compromis, et attends mon choix.
- En fin d'itération, présente un bilan de structure sans le code : nouvelles
  classes, signatures publiques, dépendances, et ce qui te semble trop complexe.
- Une décision d'architecture vérifiable devient un test dans `tests/Architecture/`.

## Interdits

- Modifier, supprimer, ignorer ou affaiblir un test existant sans mon accord, même
  pour un renommage. Ajouter un test prévu dans `plan.md` est libre.
- Toucher à `tests/Acceptance/` : ces tests m'appartiennent.
- Baisser un seuil ou ajouter une exclusion (PHPStan, Infection, CI).
- Coder une fonctionnalité non demandée, même « évidente ». Propose-la dans la
  section « Idées » de `plan.md`.
- Ajouter une dépendance sans demander.
- Écrire du code qui reconnaît les valeurs d'un test au lieu de traiter le cas général.
- Fusionner une PR ou pousser sur `main` sans ma demande explicite.

## Quand t'arrêter et demander

- Deux tentatives ratées sur le même test.
- Une règle métier ambiguë : ne choisis pas à ma place.
- Un test existant qui te semble faux.
- Une modification dans une zone sensible (voir plus bas).

## Architecture

- `src/Domain/` : PHP pur. Aucun import Symfony ou Doctrine (vérifié par
  `tests/Architecture/`).
- Le reste de `src/` : contrôleurs, formulaires, persistance. Aucune règle métier.
- Les montants sont des entiers en centimes. Jamais de `float`.

## Tests

- `tests/Acceptance/` : exemples écrits par le développeur.
- `tests/Architecture/` : décisions de conception, modifiables avec mon accord.
- `tests/Domain/` : tests unitaires et de propriétés, rapides, sans base de données.
- `tests/Web/` : tests fonctionnels (`WebTestCase`).
- Un test décrit un comportement, pas une implémentation. Pas de mock dans le domaine.

## Zones sensibles, relues par un humain

- Calcul et arrondi des montants.
- Authentification, autorisations, secrets.
- Migrations de base de données.
- `composer.json`, configuration des outils de contrôle, CI.

Signale chaque modification de ces zones par `[RELIRE]` en tête de ton résumé.

## Commande de contrôle

`composer check` enchaîne PHPUnit, PHPStan et Infection (sur `src/Domain/`).
Aucun commit si elle échoue.
