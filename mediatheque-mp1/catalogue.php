<?php
// Page catalogue, avec filtrage par ?categorie=...

declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
require __DIR__ . '/data/livres.php'; // Définit le tableau $livres.

$titre      = 'Catalogue';
$categories = listerCategories($livres);

// Par défaut : aucun filtre, on affiche tout le catalogue.
$categorieActive = null;
$erreurCategorie = null;
$livresAffiches  = $livres;

// Validation du paramètre GET « categorie ».
if (isset($_GET['categorie'])) {
    $demande = $_GET['categorie'];

    // On refuse les tableaux envoyés dans l'URL (ex. ?categorie[]=x).
    if (is_string($demande) && in_array(trim($demande), $categories, true)) {
        $categorieActive = trim($demande);
        $livresAffiches  = filtrerParCategorie($livres, $categorieActive);
    } else {
        // Catégorie inconnue : on affiche un message et aucun livre.
        $erreurCategorie = is_string($demande) ? $demande : '';
        $livresAffiches  = [];
    }
}

$nombreAffiches = count($livresAffiches);

require __DIR__ . '/includes/header.php';
?>

<section class="conteneur page page-catalogue">
    <h1>Catalogue</h1>

    <!-- Menu de filtrage par catégorie -->
    <nav class="filtres" aria-label="Filtrer par catégorie">
        <a href="catalogue.php" class="<?= $categorieActive === null && $erreurCategorie === null ? 'actif' : '' ?>">Tous</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="catalogue.php?categorie=<?= htmlspecialchars(rawurlencode($categorie), ENT_QUOTES, 'UTF-8') ?>"
               class="<?= $categorie === $categorieActive ? 'actif' : '' ?>">
                <?= htmlspecialchars(ucfirst($categorie), ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($erreurCategorie !== null): ?>
        <p class="message erreur">
            La catégorie « <?= htmlspecialchars($erreurCategorie, ENT_QUOTES, 'UTF-8') ?> » n'existe pas.
            <a href="catalogue.php">Revenir à l'affichage complet</a>.
        </p>
    <?php endif; ?>

    <p class="compteur">Nombre de livres affichés : <strong><?= $nombreAffiches ?></strong></p>

    <div class="grille">
        <?php foreach ($livresAffiches as $livre): ?>
            <?= afficherLivre($livre) ?>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
