<?php
// Sommaire du TP 2 : liens vers les trois exercices.
declare(strict_types=1);

$exercices = [
    'Exercice_1_Conditions/exercice1.php' => ['Exercice 1 : notation académique', 'Conditions : if, elseif, else, switch'],
    'Exercice_2_Boucles/exercice2.php'    => ['Exercice 2 : réservation de places de cinéma', 'Boucles : for, while, do...while'],
    'Exercice_3_Tableaux/exercice3.php'   => ['Exercice 3 : analyse des ventes d\'une boutique', 'Tableaux indexés et associatifs, foreach, count'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sommaire | TP 2 PHP</title>
    <link rel="icon" type="image/png" href="images/logo-ipnet.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="entete">
    <span class="marque"><img src="images/logo-ipnet.png" alt="IPNet Institute of Technology" width="115" height="40"><strong>TP 2 PHP - IT 231</strong></span>
</header>
<main class="conteneur">
    <h1>Travaux pratiques 2 : PHP</h1>
    <p class="sous-titre">UE IT 231 - Développement Web I. Choisissez un exercice.</p>
    <ul class="liste-exercices">
        <?php foreach ($exercices as $lien => [$titre, $notion]): ?>
            <li class="carte">
                <h2><a href="<?= $lien ?>"><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></a></h2>
                <p class="sous-titre" style="margin:0"><?= $notion ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
<footer>AKOSSOU Comlavi Didier Ethiam - IT 231 Développement Web I - 2026-2027</footer>
</body>
</html>
