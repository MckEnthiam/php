<?php
// Exercice 1 : règles de notation (sans affichage), utilisées par exercice1.php
// et par les tests.

declare(strict_types=1);

/**
 * Convertit la saisie de l'utilisateur en nombre (la virgule est acceptée).
 * Renvoie false si la saisie n'est pas un nombre.
 */
function lireMoyenne(string $saisie): float|false
{
    return filter_var(str_replace(',', '.', trim($saisie)), FILTER_VALIDATE_FLOAT);
}

/**
 * Vérifie la saisie de la moyenne.
 * Renvoie le message d'erreur à afficher, ou null si la moyenne est valide.
 */
function erreurMoyenne(string $saisie): ?string
{
    $moyenne = lireMoyenne($saisie);

    if (trim($saisie) === '') {
        return 'Veuillez saisir la moyenne générale.';
    } elseif ($moyenne === false) {
        return 'La moyenne doit être un nombre (exemple : 12,5).';
    } elseif ($moyenne < 0 || $moyenne > 20) {
        return 'Erreur : la moyenne doit être comprise entre 0 et 20. Valeur saisie : '
            . trim($saisie) . '.';
    }
    return null;
}

/** Détermine la décision académique à partir d'une moyenne valide (if / elseif / else). */
function determinerDecision(float $moyenne): string
{
    if ($moyenne < 10) {
        return 'Ajourné';
    } elseif ($moyenne < 12) {
        return 'Passable';
    } elseif ($moyenne < 14) {
        return 'Assez bien';
    } elseif ($moyenne < 16) {
        return 'Bien';
    } else {
        return 'Très bien';
    }
}

/**
 * Message personnalisé et classe CSS selon la décision (switch).
 *
 * @return array{message: string, classe: string}
 */
function messagePersonnalise(string $decision): array
{
    switch ($decision) {
        case 'Très bien':
            return ['message' => 'Félicitations ! Excellent travail.', 'classe' => 'succes'];
        case 'Bien':
            return ['message' => 'Très bon résultat, continuez sur cette lancée.', 'classe' => 'succes'];
        case 'Assez bien':
            return ['message' => 'Bon travail, vous pouvez encore progresser.', 'classe' => 'info'];
        case 'Passable':
            return ['message' => 'Vous avez validé, mais il faudra fournir plus d\'efforts.', 'classe' => 'alerte'];
        default: // Ajourné
            return ['message' => 'Vous devez reprendre les efforts pour réussir.', 'classe' => 'erreur'];
    }
}
