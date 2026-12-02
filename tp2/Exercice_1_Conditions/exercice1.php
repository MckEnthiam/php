<?php
// Exercice 1 : système de notation académique (conditions : if, elseif, else, switch).

declare(strict_types=1);

$nom      = '';
$moyenneSaisie = '';
$erreurs  = [];
$bulletin = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Saisie du nom de l'étudiant.
    $nom = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';

    // 2. Saisie de la moyenne (la virgule est acceptée : « 12,5 »).
    $moyenneSaisie = is_string($_POST['moyenne'] ?? null) ? trim($_POST['moyenne']) : '';
    $moyenne = filter_var(str_replace(',', '.', $moyenneSaisie), FILTER_VALIDATE_FLOAT);

    if ($nom === '') {
        $erreurs[] = "Veuillez saisir le nom de l'étudiant.";
    }

    // 3. Vérification : la moyenne doit être un nombre compris entre 0 et 20.
    if ($moyenneSaisie === '') {
        $erreurs[] = 'Veuillez saisir la moyenne générale.';
    } elseif ($moyenne === false) {
        $erreurs[] = 'La moyenne doit être un nombre (exemple : 12,5).';
    } elseif ($moyenne < 0 || $moyenne > 20) {
        $erreurs[] = 'Erreur : la moyenne doit être comprise entre 0 et 20. Valeur saisie : '
            . $moyenneSaisie . '.';
    }

    if (count($erreurs) === 0) {
        // 4. Détermination de la mention (if / elseif / else).
        if ($moyenne < 10) {
            $decision = 'Ajourné';
        } elseif ($moyenne < 12) {
            $decision = 'Passable';
        } elseif ($moyenne < 14) {
            $decision = 'Assez bien';
        } elseif ($moyenne < 16) {
            $decision = 'Bien';
        } else {
            $decision = 'Très bien';
        }

        // Message personnalisé selon la décision (switch).
        switch ($decision) {
            case 'Très bien':
                $message = 'Félicitations ! Excellent travail.';
                $classe  = 'succes';
                break;
            case 'Bien':
                $message = 'Très bon résultat, continuez sur cette lancée.';
                $classe  = 'succes';
                break;
            case 'Assez bien':
                $message = 'Bon travail, vous pouvez encore progresser.';
                $classe  = 'info';
                break;
            case 'Passable':
                $message = 'Vous avez validé, mais il faudra fournir plus d\'efforts.';
                $classe  = 'alerte';
                break;
            default: // Ajourné
                $message = 'Vous devez reprendre les efforts pour réussir.';
                $classe  = 'erreur';
        }

        $bulletin = [
            'nom'      => $nom,
            'moyenne'  => $moyenne,
            'decision' => $decision,
            'message'  => $message,
            'classe'   => $classe,
        ];
    }
}

/** Échappe une valeur pour l'afficher dans le HTML. */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 1 : Notation académique | TP 2 PHP</title>
    <link rel="icon" type="image/png" href="../images/logo-ipnet.png">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="entete">
    <span class="marque"><img src="../images/logo-ipnet.png" alt="IPNet Institute of Technology" width="115" height="40"><strong>TP 2 PHP - IT 231</strong></span>
    <nav>
        <a href="../index.php">Sommaire</a>
        <a class="actif" href="exercice1.php">Exercice 1</a>
        <a href="../Exercice_2_Boucles/exercice2.php">Exercice 2</a>
        <a href="../Exercice_3_Tableaux/exercice3.php">Exercice 3</a>
    </nav>
</header>

<main class="conteneur">
    <h1>Système de notation académique</h1>
    <p class="sous-titre">Saisissez le nom et la moyenne générale de l'étudiant pour obtenir sa décision.</p>

    <section class="carte">
        <form method="post" action="exercice1.php">
            <div class="champ">
                <label for="nom">Nom de l'étudiant</label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>
            </div>
            <div class="champ">
                <label for="moyenne">Moyenne générale (sur 20)</label>
                <input type="text" id="moyenne" name="moyenne" inputmode="decimal"
                       placeholder="ex. 13,75" value="<?= e($moyenneSaisie) ?>" required>
            </div>
            <button class="bouton" type="submit">Calculer la décision</button>
        </form>

        <?php foreach ($erreurs as $erreur): ?>
            <p class="message erreur"><?= e($erreur) ?></p>
        <?php endforeach; ?>
    </section>

    <?php if ($bulletin !== null): ?>
        <section class="carte bulletin">
            <h2>Bulletin récapitulatif</h2>
            <dl>
                <dt>Étudiant</dt>
                <dd><?= e($bulletin['nom']) ?></dd>
                <dt>Moyenne</dt>
                <dd><?= number_format($bulletin['moyenne'], 2, ',', ' ') ?> / 20</dd>
                <dt>Décision</dt>
                <dd><strong><?= e($bulletin['decision']) ?></strong></dd>
            </dl>
            <p class="message <?= $bulletin['classe'] ?>"><?= e($bulletin['message']) ?></p>
        </section>
    <?php endif; ?>

    <section class="carte">
        <h2>Barème</h2>
        <table>
            <thead><tr><th>Moyenne</th><th>Décision</th></tr></thead>
            <tbody>
                <tr><td>0 à 9,99</td><td>Ajourné</td></tr>
                <tr><td>10 à 11,99</td><td>Passable</td></tr>
                <tr><td>12 à 13,99</td><td>Assez bien</td></tr>
                <tr><td>14 à 15,99</td><td>Bien</td></tr>
                <tr><td>16 à 20</td><td>Très bien</td></tr>
            </tbody>
        </table>
    </section>
</main>

<footer>AKOSSOU Comlavi Didier Ethiam - IT 231 Développement Web I - 2026-2027</footer>
</body>
</html>
