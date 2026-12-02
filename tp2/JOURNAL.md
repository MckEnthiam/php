# Journal de bord : TP 2 PHP (conditions, boucles, tableaux)

**Étudiant :** AKOSSOU Comlavi Didier Ethiam
**UE :** IT 231 - Développement Web I

## Difficultés rencontrées

- **Saisie de la moyenne (exercice 1).** Un utilisateur tape souvent « 12,5 » avec une virgule, que PHP ne reconnaît pas comme un nombre. Il fallait aussi distinguer un champ vide, un texte non numérique et une valeur hors de l'intervalle 0 à 20.
- **Bornes des mentions.** Avec des moyennes décimales (9,99 ; 11,995...), écrire les intervalles « 10 à 11,99 » de façon littérale laisse des trous.
- **Boucle de réservation dans une page web (exercice 2).** En console, un `while` peut demander une saisie à chaque tour ; sur le web, chaque réservation est une nouvelle requête. Il fallait conserver l'état entre deux envois.
- **Double envoi.** Recharger la page après une réservation renvoyait le formulaire et réservait deux fois.
- **Recherche par nom (exercice 3).** « ecran » ne trouvait pas « Écran » à cause de la majuscule et de l'accent.

## Solutions apportées

- Remplacement de la virgule par un point puis validation avec `filter_var(..., FILTER_VALIDATE_FLOAT)`, et chaîne `if / elseif` séparant les trois cas d'erreur.
- Mentions calculées avec des comparaisons strictes successives (`< 10`, `< 12`, `< 14`, `< 16`, sinon Très bien) : aucun trou entre les intervalles. Le message personnalisé est choisi avec un `switch` sur la décision.
- Réservations stockées dans `$_SESSION`. Les trois boucles ont chacune un rôle : `while` pour compter les places vendues, `for` pour le montant encaissé, le plan de salle et l'historique, `do...while` pour la simulation des clients jusqu'à salle pleine.
- Schéma Post/Redirect/Get : après traitement, redirection vers la page avec un message stocké en session.
- Fonction `normaliser()` (minuscules avec `mb_strtolower` et suppression des accents) appliquée au nom et à la recherche, puis `str_contains`.

## Ce qui a été appris

- Choisir entre `if/elseif/else` (intervalles) et `switch` (valeurs précises).
- Différence entre `while` (condition testée avant) et `do...while` (au moins un passage), et `for` quand le nombre de tours est connu.
- Parcourir un tableau de tableaux associatifs avec `foreach`, y ajouter une colonne calculée, chercher un maximum et un minimum en un seul parcours, utiliser `count`.
- Valider les saisies, échapper l'affichage avec `htmlspecialchars()` et garder un état avec les sessions.
