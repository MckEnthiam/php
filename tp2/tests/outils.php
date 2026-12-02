<?php
// Mini outil de test, sans dépendance (pas de PHPUnit) : chaque fichier
// tests/test_*.php appelle verifier() puis bilan().

declare(strict_types=1);

$GLOBALS['tests_reussis'] = 0;
$GLOBALS['tests_echoues'] = 0;

/** Compare une valeur obtenue à la valeur attendue et affiche le résultat. */
function verifier(string $description, mixed $attendu, mixed $obtenu): void
{
    if ($attendu === $obtenu) {
        $GLOBALS['tests_reussis']++;
        echo "  ok    $description\n";
    } else {
        $GLOBALS['tests_echoues']++;
        echo "  ECHEC $description\n";
        echo '        attendu : ' . var_export($attendu, true) . "\n";
        echo '        obtenu  : ' . var_export($obtenu, true) . "\n";
    }
}

/** Affiche le bilan et renvoie le code de sortie (0 si tout est réussi). */
function bilan(): int
{
    $reussis = $GLOBALS['tests_reussis'];
    $echoues = $GLOBALS['tests_echoues'];
    echo "\n$reussis réussi(s), $echoues échoué(s)\n";
    return $echoues === 0 ? 0 : 1;
}
