<?php
// Exercice 2 : réservation de places de cinéma (boucles : for, while, do...while).
// Les réservations sont conservées en session : chaque envoi du formulaire
// correspond à un client qui réserve, tant qu'il reste des places.

declare(strict_types=1);

session_start();

const PLACES_TOTAL     = 30;    // 1. Nombre total de places de la salle.
const PRIX_PLACE       = 2000;  // Prix d'une place en FCFA.
const SEUIL_REDUCTION  = 5;     // Défi : réduction à partir de 5 places...
const TAUX_REDUCTION   = 0.10;  // ... de 10 %.

if (!isset($_SESSION['reservations']) || !is_array($_SESSION['reservations'])) {
    $_SESSION['reservations'] = [];
}

/** Échappe une valeur pour l'afficher dans le HTML. */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

/** Formate un montant en FCFA (ex. 18 000 FCFA). */
function fcfa(float $montant): string
{
    return number_format($montant, 0, ',', ' ') . ' FCFA';
}

/** Compte les places déjà réservées (boucle while). */
function placesVendues(array $reservations): int
{
    $total = 0;
    $i = 0;
    while ($i < count($reservations)) {
        $total += $reservations[$i]['places'];
        $i++;
    }
    return $total;
}

/** Montant total encaissé par le cinéma (boucle for). */
function montantEncaisse(array $reservations): float
{
    $total = 0.0;
    for ($i = 0; $i < count($reservations); $i++) {
        $total += $reservations[$i]['montant'];
    }
    return $total;
}

/**
 * Crée une réservation de $places places, en appliquant la réduction
 * de 10 % si le client réserve au moins 5 places.
 */
function creerReservation(int $numeroClient, int $places): array
{
    $montantBrut = $places * PRIX_PLACE;
    $reduction   = $places >= SEUIL_REDUCTION ? $montantBrut * TAUX_REDUCTION : 0.0;

    return [
        'client'    => $numeroClient,
        'places'    => $places,
        'brut'      => $montantBrut,
        'reduction' => $reduction,
        'montant'   => $montantBrut - $reduction,
    ];
}

$reservations = $_SESSION['reservations'];
$restantes    = PLACES_TOTAL - placesVendues($reservations);

// Traitement des actions, puis redirection (évite un double envoi avec F5).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $flash  = null;

    if ($action === 'reserver') {
        $places = filter_var($_POST['places'] ?? null, FILTER_VALIDATE_INT);

        if ($restantes === 0) {
            $flash = ['erreur', 'La séance est complète : plus aucune réservation possible.'];
        } elseif ($places === false) {
            $flash = ['erreur', 'Veuillez saisir un nombre entier de places.'];
        } elseif ($places < 1) {
            $flash = ['erreur', 'Une réservation doit comporter au moins une place.'];
        } elseif ($places > $restantes) {
            $flash = ['erreur', "Impossible de réserver $places places : il n'en reste que $restantes."];
        } else {
            $reservation = creerReservation(count($reservations) + 1, $places);
            $reservations[] = $reservation;
            $restantes -= $places;

            // 4. Après chaque réservation : places réservées, restantes, montant à payer.
            $texte = "Client n°{$reservation['client']} : $places place(s) réservée(s), "
                . "$restantes place(s) restante(s), montant à payer : " . fcfa($reservation['montant']);
            if ($reservation['reduction'] > 0) {
                $texte .= ' (réduction de 10 % : -' . fcfa($reservation['reduction']) . ')';
            }
            $flash = ['succes', $texte . '.'];
        }
    } elseif ($action === 'simuler' && $restantes > 0) {
        // Simulation : des clients réservent au hasard (1 à 6 places)
        // jusqu'à ce que la salle soit pleine (boucle do...while).
        $ajoutes = 0;
        do {
            $places = random_int(1, min(6, $restantes));
            $reservations[] = creerReservation(count($reservations) + 1, $places);
            $restantes -= $places;
            $ajoutes++;
        } while ($restantes > 0);
        $flash = ['info', "Simulation : $ajoutes client(s) supplémentaire(s) ont réservé les places restantes."];
    } elseif ($action === 'reinitialiser') {
        $reservations = [];
        $flash = ['info', 'Nouvelle séance : les 30 places sont de nouveau disponibles.'];
    }

    $_SESSION['reservations'] = $reservations;
    $_SESSION['flash'] = $flash;
    header('Location: exercice2.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$vendues   = placesVendues($reservations);
$encaisse  = montantEncaisse($reservations);
$complete  = $restantes === 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 2 : Réservation cinéma | TP 2 PHP</title>
    <link rel="icon" type="image/png" href="../images/logo-ipnet.png">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="entete">
    <span class="marque"><img src="../images/logo-ipnet.png" alt="IPNet Institute of Technology" width="115" height="40"><strong>TP 2 PHP - IT 231</strong></span>
    <nav>
        <a href="../index.php">Sommaire</a>
        <a href="../Exercice_1_Conditions/exercice1.php">Exercice 1</a>
        <a class="actif" href="exercice2.php">Exercice 2</a>
        <a href="../Exercice_3_Tableaux/exercice3.php">Exercice 3</a>
    </nav>
</header>

<main class="conteneur">
    <h1>Réservation de places de cinéma</h1>
    <p class="sous-titre">
        Salle de <?= PLACES_TOTAL ?> places, <?= fcfa(PRIX_PLACE) ?> la place.
        Réduction de 10 % à partir de <?= SEUIL_REDUCTION ?> places réservées en une fois.
    </p>

    <?php if ($flash !== null): ?>
        <p class="message <?= e($flash[0]) ?>"><?= e($flash[1]) ?></p>
    <?php endif; ?>

    <section class="carte">
        <?php if ($complete): ?>
            <!-- 5. Toutes les places sont réservées. -->
            <p class="message alerte"><strong>La séance est complète.</strong> Toutes les places ont été réservées.</p>
        <?php else: ?>
            <h2>Nouvelle réservation (client n°<?= count($reservations) + 1 ?>)</h2>
            <form method="post" action="exercice2.php" class="ligne-form">
                <input type="hidden" name="action" value="reserver">
                <div class="champ">
                    <label for="places">Nombre de places (1 à <?= $restantes ?>)</label>
                    <input type="number" id="places" name="places" min="1" max="<?= $restantes ?>" value="1" required>
                </div>
                <button class="bouton" type="submit">Réserver</button>
            </form>
        <?php endif; ?>

        <form method="post" action="exercice2.php" class="ligne-form" style="margin-top:14px">
            <?php if (!$complete): ?>
                <button class="bouton secondaire" type="submit" name="action" value="simuler">Simuler les clients restants</button>
            <?php endif; ?>
            <button class="bouton secondaire" type="submit" name="action" value="reinitialiser">Nouvelle séance</button>
        </form>
    </section>

    <section class="carte">
        <h2>Plan de la salle</h2>
        <div class="salle">
            <?php for ($siege = 1; $siege <= PLACES_TOTAL; $siege++): ?>
                <span class="siege<?= $siege <= $vendues ? ' occupe' : '' ?>"><?= $siege ?></span>
            <?php endfor; ?>
        </div>
    </section>

    <section class="carte">
        <h2>Bilan de la séance</h2>
        <div class="grille-chiffres">
            <div class="chiffre"><span>Places vendues</span><strong><?= $vendues ?></strong></div>
            <div class="chiffre"><span>Places restantes</span><strong><?= $restantes ?></strong></div>
            <div class="chiffre"><span>Montant total encaissé</span><strong><?= fcfa($encaisse) ?></strong></div>
        </div>
    </section>

    <?php if (count($reservations) > 0): ?>
        <section class="carte">
            <h2>Historique des réservations</h2>
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th class="nombre">Places</th>
                        <th class="nombre">Montant brut</th>
                        <th class="nombre">Réduction</th>
                        <th class="nombre">Montant payé</th>
                        <th class="nombre">Restantes après</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $restantesApres = PLACES_TOTAL; ?>
                    <?php for ($i = 0; $i < count($reservations); $i++): ?>
                        <?php $r = $reservations[$i]; $restantesApres -= $r['places']; ?>
                        <tr>
                            <td>Client n°<?= $r['client'] ?></td>
                            <td class="nombre"><?= $r['places'] ?></td>
                            <td class="nombre"><?= fcfa($r['brut']) ?></td>
                            <td class="nombre"><?= $r['reduction'] > 0 ? '-' . fcfa($r['reduction']) : '-' ?></td>
                            <td class="nombre"><?= fcfa($r['montant']) ?></td>
                            <td class="nombre"><?= $restantesApres ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="nombre"><?= $vendues ?></td>
                        <td></td><td></td>
                        <td class="nombre"><?= fcfa($encaisse) ?></td>
                        <td class="nombre"><?= $restantes ?></td>
                    </tr>
                </tfoot>
            </table>
        </section>
    <?php endif; ?>
</main>

<footer>AKOSSOU Comlavi Didier Ethiam - IT 231 Développement Web I - 2026-2027</footer>
</body>
</html>
