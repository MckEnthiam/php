# Journal de bord : TP 1 PHP (Médiathèque IPNET)

**Étudiant :** AKOSSOU Comlavi Didier Ethiam
**UE :** IT 231 - Développement Web I

## Difficultés rencontrées

- **Passer les paramètres dans l'URL.** Pour le filtrage et la page détail, il faut lire `$_GET` sans provoquer de notice si le paramètre est absent, ou s'il est mal formé (par exemple `?categorie[]=x`, qui donne un tableau et non une chaîne).
- **Identifiants invalides.** Un `?id=abc` ou un `id` inexistant doit afficher un message propre et non une page vide ou une erreur PHP.
- **Affichage des données dans le HTML.** Il est facile d'oublier `htmlspecialchars()` sur un champ, comme un titre contenant une apostrophe ou une esperluette.
- **Include et chemins.** Le mélange de `include`, `require` et des chemins relatifs peut faire échouer le script selon le dossier d'où on lance la page. Utiliser `__DIR__` règle le problème.

## Solutions apportées

- Validation du paramètre `categorie` : la valeur doit être une chaîne et figurer dans la liste des catégories calculée à partir du tableau. Sinon, un message d'erreur est affiché et aucun livre n'est listé.
- Validation du paramètre `id` avec `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`, puis recherche avec `trouverLivreParId()`. Le retour `null` déclenche le message « Aucun livre ne correspond à l'identifiant ».
- Centralisation de l'affichage d'un livre dans `afficherLivre()` : l'échappement est fait à un seul endroit, ce qui évite les oublis.
- Découpage du site en `header.php` et `footer.php`, inclus par chaque page, pour éviter de répéter le même HTML.
- Utilisation de `declare(strict_types=1)` pour détecter plus tôt les erreurs de type.

## Ce qui a été appris

- Générer du HTML dynamique avec PHP : boucles `foreach` dans le gabarit, et syntaxe courte `<?= ... ?>`.
- Manipuler des tableaux associatifs : `array_filter`, `array_column`, `array_unique`, et la recherche par identifiant.
- Écrire des fonctions typées (`array`, `string`, `int`, `?array`) et documentées avec PHPDoc.
- Sécuriser l'affichage (`htmlspecialchars()`) et valider les paramètres d'URL.
- Organiser un mini-site en plusieurs fichiers, avec une structure claire et des commits réguliers dans Git.
