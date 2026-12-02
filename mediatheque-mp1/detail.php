<?php
// Page détail d'un livre, via ?id=...

declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
require __DIR__ . '/data/livres.php'; // Définit le tableau $livres.

$titre  = 'Détail du livre';
$livre  = null;
$erreur = null;

// filter_input renvoie null si le paramètre est absent, false s'il n'est pas un entier.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!is_int($id)) {
    $erreur = 'Identifiant de livre absent ou invalide.';
} else {
    $livre = trouverLivreParId($livres, $id);

    if ($livre === null) {
        $erreur = "Aucun livre ne correspond à l'identifiant {$id}.";
    } else {
        $titre = $livre['titre'];
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="conteneur page page-detail">
    <?php if ($erreur !== null): ?>
        <h1>Livre introuvable</h1>
        <p class="message erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <p><a class="lien" href="catalogue.php">Retour au catalogue</a></p>
    <?php else: ?>
        <h1><?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="auteur"><?= htmlspecialchars($livre['auteur'], ENT_QUOTES, 'UTF-8') ?></p>

        <table class="tableau-detail">
            <tr>
                <th>Année</th>
                <td><?= htmlspecialchars((string) $livre['annee'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Catégorie</th>
                <td><?= htmlspecialchars(ucfirst((string) $livre['categorie']), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Prix</th>
                <td><?= htmlspecialchars(number_format((float) $livre['prix'], 2, ',', ' ') . ' €', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Disponibilité</th>
                <td>
                    <span class="badge <?= $livre['disponible'] ? 'dispo' : 'indispo' ?>">
                        <?= $livre['disponible'] ? 'Disponible' : 'Emprunté' ?>
                    </span>
                </td>
            </tr>
        </table>

        <p><a class="lien" href="catalogue.php">Retour au catalogue</a></p>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
