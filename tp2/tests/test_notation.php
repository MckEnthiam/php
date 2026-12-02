<?php
// Tests de l'exercice 1 : php tp2/tests/test_notation.php

declare(strict_types=1);

require __DIR__ . '/outils.php';
require __DIR__ . '/../Exercice_1_Conditions/notation.php';

echo "Exercice 1 : décision selon la moyenne\n";
$bornes = [
    [0.0, 'Ajourné'], [9.99, 'Ajourné'],
    [10.0, 'Passable'], [11.99, 'Passable'],
    [12.0, 'Assez bien'], [13.99, 'Assez bien'],
    [14.0, 'Bien'], [15.99, 'Bien'],
    [16.0, 'Très bien'], [20.0, 'Très bien'],
];
foreach ($bornes as [$moyenne, $decision]) {
    verifier("$moyenne donne $decision", $decision, determinerDecision($moyenne));
}
// Une moyenne comme 11,995 ne doit tomber dans aucun « trou » entre deux intervalles.
verifier('11.995 donne Passable', 'Passable', determinerDecision(11.995));

echo "\nExercice 1 : saisie de la moyenne\n";
verifier('« 12,5 » (virgule) est lu comme 12.5', 12.5, lireMoyenne('12,5'));
verifier('« 15 » est lu comme 15.0', 15.0, lireMoyenne('15'));
verifier('« abc » est refusé', false, lireMoyenne('abc'));
verifier('« 0 » est valide', null, erreurMoyenne('0'));
verifier('« 20 » est valide', null, erreurMoyenne('20'));
verifier('« -1 » est refusé', true, str_starts_with((string) erreurMoyenne('-1'), 'Erreur'));
verifier('« 20,01 » est refusé', true, str_starts_with((string) erreurMoyenne('20,01'), 'Erreur'));
verifier('une saisie vide est refusée', 'Veuillez saisir la moyenne générale.', erreurMoyenne('  '));

echo "\nExercice 1 : messages imposés par l'énoncé\n";
verifier('Très bien : félicitations', 'Félicitations ! Excellent travail.', messagePersonnalise('Très bien')['message']);
verifier('Ajourné : reprendre les efforts', 'Vous devez reprendre les efforts pour réussir.', messagePersonnalise('Ajourné')['message']);

exit(bilan());
