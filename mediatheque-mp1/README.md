# Médiathèque IPNET : catalogue dynamique

Mini-projet PHP (UE IT 231 - Développement Web I, TP 1). Le site affiche le catalogue de livres de la médiathèque IPNET. Il n'y a pas de base de données : les livres sont stockés dans un tableau associatif PHP.

## Prérequis

- PHP 8.0 ou supérieur (aucun framework, aucune dépendance externe)
- Un serveur local : XAMPP, WAMP, MAMP, ou simplement le serveur intégré de PHP
- Git (optionnel, pour consulter l'historique des commits)

## Installation et lancement

### Avec XAMPP / WAMP / MAMP

1. Copier le dossier `mediatheque-mp1/` dans le dossier web du serveur (`htdocs/` pour XAMPP, `www/` pour WAMP).
2. Démarrer Apache.
3. Ouvrir <http://localhost/mediatheque-mp1/> dans le navigateur.

### Avec le serveur intégré de PHP

```bash
cd mediatheque-mp1
php -S localhost:8000
```

Puis ouvrir <http://localhost:8000/>.

## Pages du site

| Page | Adresse | Description |
|---|---|---|
| Accueil | `index.php` | Message de bienvenue, lien vers le catalogue, nombre de livres disponibles |
| Catalogue | `catalogue.php` | Liste des livres sous forme de cartes, avec le nombre de livres affichés |
| Filtrage | `catalogue.php?categorie=roman` | Filtre par catégorie ; message d'erreur si la catégorie n'existe pas |
| Détail | `detail.php?id=3` | Informations complètes d'un livre ; message d'erreur si l'identifiant est absent ou invalide |
| À propos | `apropos.php` | Présentation de la médiathèque et date du jour |

## Fonctionnalités réalisées

- [x] Page d'accueil avec message de bienvenue, lien vers le catalogue et compteur de livres (total et disponibles, calculés en PHP)
- [x] Catalogue affichant tous les livres (titre, auteur, année, catégorie, prix, disponibilité) et le nombre de livres affichés
- [x] Filtrage par catégorie via le paramètre GET `categorie`, avec validation et menu de retour à l'affichage complet
- [x] Page détail via le paramètre GET `id`, avec vérification de l'existence de l'identifiant
- [x] Page « À propos » avec une fonction PHP qui affiche la date du jour
- [x] Tableau de 10 livres dans `data/livres.php`
- [x] Fonctions `afficherLivre`, `filtrerParCategorie`, `trouverLivreParId` et `compterLivresDisponibles` dans `includes/fonctions.php`
- [x] Échappement de toutes les données affichées avec `htmlspecialchars()`
- [x] Mise en page responsive (grille de cartes, adaptation aux petits écrans)

## Structure du projet

```
mediatheque-mp1/
├── index.php            Page d'accueil
├── catalogue.php        Catalogue et filtrage par catégorie
├── detail.php           Détail d'un livre
├── apropos.php          Page « À propos »
├── includes/
│   ├── header.php       En-tête HTML commun (menu, balise <head>)
│   ├── footer.php       Pied de page commun
│   └── fonctions.php    Fonctions utilitaires
├── data/
│   └── livres.php       Tableau $livres (données du catalogue)
├── css/
│   └── style.css        Feuille de style (charte visuelle du site officiel IPNET)
├── images/
│   └── logo-ipnet.png   Logo de IPNet Institute of Technology
├── JOURNAL.md           Journal de bord du TP
└── README.md
```

## Ajouter un livre

Ajouter un tableau dans `data/livres.php`, avec les clés `id`, `titre`, `auteur`, `annee`, `categorie`, `prix` et `disponible`. L'`id` doit être unique. Les catégories (menu de filtrage) sont déduites automatiquement des livres présents.

## Sécurité de base

- Toute donnée affichée passe par `htmlspecialchars()` avec `ENT_QUOTES` et l'encodage UTF-8.
- Le paramètre `categorie` n'est accepté que s'il correspond à une catégorie existante. Les tableaux envoyés dans l'URL sont refusés.
- Le paramètre `id` est validé avec `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`.
