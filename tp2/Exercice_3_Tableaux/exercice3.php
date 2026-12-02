<?php
// Exercice 3 : analyse des ventes d'une boutique (tableaux, foreach, count).

declare(strict_types=1);

// 1. Chaque produit est un tableau associatif ; la liste est un tableau indexé.
$produits = [
    ['nom' => 'Clavier',    'prix' => 5000,  'quantite' => 8],
    ['nom' => 'Souris',     'prix' => 3000,  'quantite' => 12],
    ['nom' => 'Écran',      'prix' => 75000, 'quantite' => 4],
    ['nom' => 'Casque',     'prix' => 8000,  'quantite' => 6],
    ['nom' => 'Clé USB',    'prix' => 4000,  'quantite' => 15],
    ['nom' => 'Disque dur', 'prix' => 35000, 'quantite' => 3],
];

const SEUIL_QUANTITE = 8;

/** Échappe une valeur pour l'afficher dans le HTML. */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

/** Formate un montant en FCFA (ex. 75 000 FCFA). */
function fcfa(float $montant): string
{
    return number_format($montant, 0, ',', ' ') . ' FCFA';
}

/** Met un texte en minuscules sans accents, pour une recherche tolérante. */
function normaliser(string $texte): string
{
    $texte = mb_strtolower(trim($texte), 'UTF-8');
    return strtr($texte, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'à' => 'a', 'â' => 'a',
        'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ç' => 'c']);
}

// 2. Chiffre d'affaires de chaque produit (prix x quantité), ajouté au tableau.
foreach ($produits as $indice => $produit) {
    $produits[$indice]['ca'] = $produit['prix'] * $produit['quantite'];
}

// 3 à 5 et exigences supplémentaires : un seul parcours du tableau.
$caTotal            = 0;
$quantiteTotale     = 0;
$meilleurCa         = $produits[0];
$plusVendu          = $produits[0];
$moinsVendu         = $produits[0];
$produitsAuDessusSeuil = [];

foreach ($produits as $produit) {
    $caTotal        += $produit['ca'];
    $quantiteTotale += $produit['quantite'];

    if ($produit['ca'] > $meilleurCa['ca']) {
        $meilleurCa = $produit;
    }
    if ($produit['quantite'] > $plusVendu['quantite']) {
        $plusVendu = $produit;
    }
    if ($produit['quantite'] < $moinsVendu['quantite']) {
        $moinsVendu = $produit;
    }
    if ($produit['quantite'] >= SEUIL_QUANTITE) {
        $produitsAuDessusSeuil[] = $produit['nom'];
    }
}

// 6. Nombre de produits différents vendus.
$nombreProduits = count($produits);

// Chiffre d'affaires moyen par produit.
$caMoyen = $caTotal / $nombreProduits;

// Défi : recherche d'un produit par son nom (paramètre GET « recherche »).
$recherche  = is_string($_GET['recherche'] ?? null) ? trim($_GET['recherche']) : '';
$resultats  = [];
if ($recherche !== '') {
    foreach ($produits as $produit) {
        if (str_contains(normaliser($produit['nom']), normaliser($recherche))) {
            $resultats[] = $produit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3 : Analyse des ventes | TP 2 PHP</title>
    <link rel="icon" type="image/png" href="../images/logo-ipnet.png">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="entete">
    <span class="marque"><img src="../images/logo-ipnet.png" alt="IPNet Institute of Technology" width="115" height="40"><strong>TP 2 PHP - IT 231</strong></span>
    <nav>
        <a href="../index.php">Sommaire</a>
        <a href="../Exercice_1_Conditions/exercice1.php">Exercice 1</a>
        <a href="../Exercice_2_Boucles/exercice2.php">Exercice 2</a>
        <a class="actif" href="exercice3.php">Exercice 3</a>
    </nav>
</header>

<main class="conteneur">
    <h1>Analyse des ventes de la journée</h1>
    <p class="sous-titre">Boutique informatique : ventes par produit et indicateurs.</p>

    <section class="carte">
        <h2>Rechercher un produit</h2>
        <form method="get" action="exercice3.php" class="ligne-form">
            <div class="champ">
                <label for="recherche">Nom du produit</label>
                <input type="text" id="recherche" name="recherche" placeholder="ex. écran, clé"
                       value="<?= e($recherche) ?>">
            </div>
            <button class="bouton" type="submit">Rechercher</button>
            <?php if ($recherche !== ''): ?>
                <a class="bouton secondaire" href="exercice3.php">Effacer</a>
            <?php endif; ?>
        </form>

        <?php if ($recherche !== ''): ?>
            <?php if (count($resultats) === 0): ?>
                <p class="message erreur">Aucun produit ne correspond à « <?= e($recherche) ?> ».</p>
            <?php else: ?>
                <?php foreach ($resultats as $produit): ?>
                    <div class="message info">
                        <strong><?= e($produit['nom']) ?></strong> :
                        prix unitaire <?= fcfa($produit['prix']) ?>,
                        quantité vendue <?= $produit['quantite'] ?>,
                        chiffre d'affaires <?= fcfa($produit['ca']) ?>
                        (<?= number_format($produit['ca'] / $caTotal * 100, 1, ',', ' ') ?> % du total).
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <section class="carte">
        <h2>Liste des produits vendus</h2>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="nombre">Prix unitaire</th>
                    <th class="nombre">Quantité vendue</th>
                    <th class="nombre">Chiffre d'affaires</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><?= e($produit['nom']) ?></td>
                        <td class="nombre"><?= fcfa($produit['prix']) ?></td>
                        <td class="nombre"><?= $produit['quantite'] ?></td>
                        <td class="nombre"><?= fcfa($produit['ca']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td></td>
                    <td class="nombre"><?= $quantiteTotale ?></td>
                    <td class="nombre"><?= fcfa($caTotal) ?></td>
                </tr>
            </tfoot>
        </table>
    </section>

    <section class="carte">
        <h2>Indicateurs</h2>
        <div class="grille-chiffres">
            <div class="chiffre"><span>Chiffre d'affaires total</span><strong><?= fcfa($caTotal) ?></strong></div>
            <div class="chiffre"><span>Produits différents vendus</span><strong><?= $nombreProduits ?></strong></div>
            <div class="chiffre"><span>CA moyen par produit</span><strong><?= fcfa($caMoyen) ?></strong></div>
            <div class="chiffre">
                <span>Meilleur chiffre d'affaires</span>
                <strong><?= e($meilleurCa['nom']) ?></strong>
                <span><?= fcfa($meilleurCa['ca']) ?></span>
            </div>
            <div class="chiffre">
                <span>Plus grande quantité vendue</span>
                <strong><?= e($plusVendu['nom']) ?></strong>
                <span><?= $plusVendu['quantite'] ?> unités</span>
            </div>
            <div class="chiffre">
                <span>Produit le moins vendu</span>
                <strong><?= e($moinsVendu['nom']) ?></strong>
                <span><?= $moinsVendu['quantite'] ?> unités</span>
            </div>
        </div>
    </section>

    <section class="carte">
        <h2>Produits vendus à <?= SEUIL_QUANTITE ?> unités ou plus</h2>
        <ul>
            <?php foreach ($produitsAuDessusSeuil as $nom): ?>
                <li><?= e($nom) ?></li>
            <?php endforeach; ?>
        </ul>
        <p><?= count($produitsAuDessusSeuil) ?> produit(s) sur <?= $nombreProduits ?>.</p>
    </section>
</main>

<footer>AKOSSOU Comlavi Didier Ethiam - IT 231 Développement Web I - 2026-2027</footer>
</body>
</html>
