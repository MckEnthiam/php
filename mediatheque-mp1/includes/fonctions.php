<?php
// Fonctions utilitaires du catalogue.

declare(strict_types=1);

date_default_timezone_set('Africa/Lome');

// Construit la carte HTML d'un livre (données échappées avec htmlspecialchars).
function afficherLivre(array $livre): string
{
    $id         = (int) $livre['id'];
    $titre      = htmlspecialchars((string) $livre['titre'], ENT_QUOTES, 'UTF-8');
    $auteur     = htmlspecialchars((string) $livre['auteur'], ENT_QUOTES, 'UTF-8');
    $annee      = htmlspecialchars((string) $livre['annee'], ENT_QUOTES, 'UTF-8');
    $categorie  = htmlspecialchars((string) $livre['categorie'], ENT_QUOTES, 'UTF-8');
    $prix       = htmlspecialchars(number_format((float) $livre['prix'], 2, ',', ' ') . ' €', ENT_QUOTES, 'UTF-8');

    // Le libellé et la classe CSS dépendent de la disponibilité du livre.
    $disponible = (bool) $livre['disponible'];
    $libelle    = $disponible ? 'Disponible' : 'Emprunté';
    $classe     = $disponible ? 'dispo' : 'indispo';

    return <<<HTML
    <article class="carte">
        <h3>{$titre}</h3>
        <p class="auteur">{$auteur}</p>
        <ul class="infos">
            <li><span>Année</span> {$annee}</li>
            <li><span>Catégorie</span> {$categorie}</li>
            <li><span>Prix</span> {$prix}</li>
        </ul>
        <p class="badge {$classe}">{$libelle}</p>
        <a class="lien" href="detail.php?id={$id}">Voir le détail</a>
    </article>
    HTML;
}

// Retourne les livres d'une catégorie donnée.
function filtrerParCategorie(array $livres, string $categorie): array
{
    // array_values réindexe le résultat pour avoir une liste propre.
    return array_values(
        array_filter($livres, fn(array $livre): bool => $livre['categorie'] === $categorie)
    );
}

// Recherche un livre par son identifiant ; renvoie null si absent.
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ((int) $livre['id'] === $id) {
            return $livre;
        }
    }

    return null;
}

// Compte les livres actuellement disponibles.
function compterLivresDisponibles(array $livres): int
{
    $disponibles = array_filter($livres, fn(array $livre): bool => (bool) $livre['disponible']);

    return count($disponibles);
}

// Liste les catégories du catalogue, sans doublon, triées.
function listerCategories(array $livres): array
{
    $categories = array_unique(array_column($livres, 'categorie'));
    sort($categories);

    return $categories;
}

// Date du jour en français, ex. « lundi 2 mars 2026 ».
function dateDuJour(): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
              'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

    $jour     = $jours[(int) date('w')];
    $numero   = (int) date('j');
    $nomMois  = $mois[(int) date('n')];
    $annee    = date('Y');

    return "{$jour} {$numero} {$nomMois} {$annee}";
}
