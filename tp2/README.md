# TP 2 PHP : conditions, boucles et tableaux

Travaux pratiques 2 de l'UE IT 231 - Développement Web I (Licence 2, semestre 3, 2026-2027).
Trois programmes PHP présentés sous forme de pages web, sans base de données ni dépendance externe.

**Étudiant :** AKOSSOU Comlavi Didier Ethiam

## Prérequis

- PHP 8.0 ou supérieur (aucun framework, aucune dépendance externe)
- Un serveur local : XAMPP, WAMP, MAMP, ou simplement le serveur intégré de PHP

## Installation et lancement

### Avec XAMPP / WAMP / MAMP

1. Copier le dossier `AKOSSOU_COMLAVI_DIDIER_ETHIAM_PHP_TP2/` dans le dossier web du serveur (`htdocs/` pour XAMPP, `www/` pour WAMP).
2. Démarrer Apache.
3. Ouvrir <http://localhost/AKOSSOU_COMLAVI_DIDIER_ETHIAM_PHP_TP2/> dans le navigateur.

### Avec le serveur intégré de PHP

```bash
cd AKOSSOU_COMLAVI_DIDIER_ETHIAM_PHP_TP2
php -S localhost:8000
```

Puis ouvrir <http://localhost:8000/>.

## Pages

| Page | Adresse | Notions | Description |
|---|---|---|---|
| Sommaire | `index.php` | | Liens vers les trois exercices |
| Exercice 1 | `Exercice_1_Conditions/exercice1.php` | if, elseif, else, switch | Notation académique : décision et bulletin à partir de la moyenne |
| Exercice 2 | `Exercice_2_Boucles/exercice2.php` | for, while, do...while | Réservation des 30 places d'une séance de cinéma |
| Exercice 3 | `Exercice_3_Tableaux/exercice3.php` | tableaux, foreach, count | Analyse des ventes d'une boutique informatique |

## Fonctionnalités réalisées

### Exercice 1 : notation académique

- [x] Saisie du nom de l'étudiant et de sa moyenne sur 20 (formulaire POST ; la virgule est acceptée, ex. `12,5`)
- [x] Vérification que la moyenne est un nombre compris entre 0 et 20, message d'erreur sinon (négative, supérieure à 20, vide ou non numérique)
- [x] Décision calculée avec `if / elseif / else` : Ajourné, Passable, Assez bien, Bien, Très bien
- [x] Bulletin récapitulatif : nom, moyenne, décision et message personnalisé choisi avec `switch`
- [x] « Félicitations ! Excellent travail. » à partir de 16 ; « Vous devez reprendre les efforts pour réussir. » sous 10

### Exercice 2 : réservation de places de cinéma

- [x] Salle de 30 places à 2 000 FCFA la place
- [x] Réservation d'une ou plusieurs places par client, répétée tant qu'il reste des places (réservations conservées en session)
- [x] Après chaque réservation : places réservées, places restantes, montant à payer
- [x] Refus d'une réservation de moins d'une place ou de plus de places que celles disponibles
- [x] Message « séance complète » quand les 30 places sont vendues
- [x] Bilan : places vendues, places restantes, montant total encaissé, et historique des réservations
- [x] Défi : réduction de 10 % à partir de 5 places réservées en une fois
- [x] Les trois boucles : `while` (places vendues), `for` (montant encaissé, plan de la salle, historique), `do...while` (simulation de clients jusqu'à salle pleine)
- [x] Bouton « Nouvelle séance » pour tout remettre à zéro

### Exercice 3 : analyse des ventes

- [x] Produits stockés dans un tableau indexé de tableaux associatifs (`nom`, `prix`, `quantite`)
- [x] Liste des produits avec prix unitaire, quantité vendue et chiffre d'affaires (`foreach`)
- [x] Chiffre d'affaires total : 589 000 FCFA
- [x] Produit au plus fort chiffre d'affaires (Écran) et produit le plus vendu en quantité (Clé USB)
- [x] Nombre de produits différents vendus avec `count` (6)
- [x] Produits vendus à 8 unités ou plus, produit le moins vendu (Disque dur), chiffre d'affaires moyen par produit
- [x] Défi : recherche d'un produit par son nom (insensible aux majuscules et aux accents : `ecran` trouve `Écran`)

## Structure du projet

```
AKOSSOU_COMLAVI_DIDIER_ETHIAM_PHP_TP2/
├── index.php                          Sommaire
├── Exercice_1_Conditions/
│   └── exercice1.php                  Notation académique
├── Exercice_2_Boucles/
│   └── exercice2.php                  Réservation de cinéma
├── Exercice_3_Tableaux/
│   └── exercice3.php                  Analyse des ventes
├── style.css                          Feuille de style commune (charte du TP 1)
├── images/
│   └── logo-ipnet.png                 Logo de IPNet Institute of Technology
├── JOURNAL.md                         Journal de bord du TP
└── README.md
```

## Tests

Les règles de calcul sont testées par de petits scripts PHP, sans dépendance :

```bash
php tests/test_notation.php
```

Les tests sont aussi lancés automatiquement par la GitHub Action du dépôt.

## Sécurité de base

- Toute donnée saisie et réaffichée passe par `htmlspecialchars()` avec `ENT_QUOTES` et l'encodage UTF-8.
- Les nombres sont validés avec `filter_var()` (`FILTER_VALIDATE_FLOAT`, `FILTER_VALIDATE_INT`) ; les tableaux envoyés à la place d'une chaîne sont refusés.
- Exercice 2 : schéma Post/Redirect/Get, pour qu'un rechargement de page ne refasse pas la dernière réservation.
- `declare(strict_types=1)` dans chaque fichier.
